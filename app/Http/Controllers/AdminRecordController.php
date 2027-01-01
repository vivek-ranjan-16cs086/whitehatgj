<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CustomerScheme;
use App\Models\CustomerStory;
use App\Models\ExchangeEnquiry;
use App\Models\HomeBanner;
use App\Models\NewsletterSubscriber;
use App\Models\Payment;
use App\Models\ProductCategory;
use App\Models\Scheme;
use App\Models\SchemeEnquiry;
use App\Models\SchemeInstallment;
use App\Models\StorePromise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminRecordController extends Controller
{
    private const CREATE = ['customers','enquiries','exchanges','subscribers','enrolments','installments','payments'];
    private const EDIT = [
        'customers' => User::class, 'enquiries' => SchemeEnquiry::class,
        'subscribers' => NewsletterSubscriber::class, 'enrolments' => CustomerScheme::class,
        'installments' => SchemeInstallment::class, 'payments' => Payment::class,
        'categories' => ProductCategory::class, 'banners' => HomeBanner::class,
        'stories' => CustomerStory::class, 'promises' => StorePromise::class,
    ];

    private function authorizeRecord(Request $request, string $module, bool $edit): void
    {
        abort_unless($request->user()->is_active && in_array($request->user()->role, ['admin','staff'], true), 403);
        abort_unless($edit ? isset(self::EDIT[$module]) : in_array($module, self::CREATE, true), 404);
    }

    private function record(string $module, int $id)
    {
        $query = self::EDIT[$module]::query();
        if ($module === 'customers') {
            $query->where('role', 'customer');
        }
        $row = $query->findOrFail($id);
        if ($module === 'installments') {
            abort_unless($row->status !== 'paid' && $row->customerScheme->status === 'active', 409);
        }
        return $row;
    }

    private function listUrl(string $module): string
    {
        return route("admin.$module.index");
    }

    public function create(Request $request, string $module)
    {
        $this->authorizeRecord($request, $module, false);
        return $this->form($module);
    }

    public function edit(Request $request)
    {
        $module = $request->route('module');
        $id = (int) $request->route('id');
        $this->authorizeRecord($request, $module, true);
        return $this->form($module, $this->record($module, $id));
    }

    private function form(string $module, $record = null)
    {
        $mode = $record ? 'edit' : 'create';
        $listUrl = $this->listUrl($module);
        $options = match ($module) {
            'categories' => ProductCategory::whereNull('parent_id')->where('id','!=',$record->id)->orderBy('name')->pluck('name','id'),
            'enquiries', 'enrolments' => Scheme::when($module === 'enrolments', fn ($q) => $q->where('is_active', true))->orderBy('name')->get(),
            'installments' => $record ? [] : CustomerScheme::with('user','scheme')->where('status','pending')->get(),
            'payments' => $record ? [] : SchemeInstallment::with('customerScheme.user','customerScheme.scheme')
                ->whereHas('customerScheme', fn ($q) => $q->where('status','active'))
                ->where('status','!=','paid')->orderBy('due_date')->get(),
            default => [],
        };
        return view("admin.$module-$mode", compact('record','module','listUrl','options'));
    }

    public function store(Request $request, string $module, AdminController $operations)
    {
        $this->authorizeRecord($request, $module, false);
        if ($module === 'payments') {
            $data = $request->validate(['installment' => 'required|integer']);
            return $operations->cashPayment($request, SchemeInstallment::findOrFail($data['installment']));
        }
        if ($module === 'installments') {
            $data = $request->validate(['enrollment' => 'required|integer']);
            return $operations->activate($request, CustomerScheme::findOrFail($data['enrollment']));
        }
        if ($module === 'enrolments') {
            $data = $request->validate(['phone' => 'required|string|max:20', 'scheme_id' => 'required|integer',
                'monthly_amount' => 'nullable|numeric|decimal:0,2|between:1,10000000']);
            DB::transaction(function () use ($request, $data) {
                $user = User::where('role','customer')->where('is_active',true)->where('phone',$data['phone'])->lockForUpdate()->first();
                if ($user && config('mobile.enabled') && !$user->canEnrol()) {
                    throw ValidationException::withMessages(['phone' => 'Approve customer KYC before enrolment.']);
                }
                $scheme = Scheme::where('is_active',true)->findOrFail($data['scheme_id']);
                if (!$user) {
                    throw ValidationException::withMessages(['phone' => 'Enter the mobile number of an active customer.']);
                }
                $amount = $scheme->monthly_amount ?? $data['monthly_amount'] ?? null;
                if (!$amount || $user->customerSchemes()->where('scheme_id',$scheme->id)->whereIn('status',['pending','active'])->exists()) {
                    throw ValidationException::withMessages(['scheme_id' => !$amount ? 'Enter the monthly amount.' : 'This customer already has a pending or active enrollment.']);
                }
                $row = $user->customerSchemes()->create(['scheme_id'=>$scheme->id,'monthly_amount'=>$amount,'status'=>'pending']);
                $row->installments()->create(['installment_number'=>1,'due_date'=>today(),'amount'=>$amount,'status'=>'due']);
                if (config('mobile.enabled')) {
                    \App\Models\SchemeSelection::whereKey($user->id)->where('scheme_id', $scheme->id)->delete();
                }
                AuditLog::record($request, 'enrollment.created', $row);
            });
            return to_route('admin.enrolments.index')->with('success', 'Enrollment ready for activation.');
        }
        $model = $module === 'exchanges' ? ExchangeEnquiry::class : self::EDIT[$module];
        $row = new $model();
        return $this->save($request, $module, $row);
    }

    public function update(Request $request, AdminController $operations)
    {
        $module = $request->route('module');
        $id = (int) $request->route('id');
        $this->authorizeRecord($request, $module, true);
        $row = $this->record($module, $id);
        if ($module === 'enrolments' && $request->boolean('activate')) {
            return $operations->activate($request, $row);
        }
        if ($module === 'installments') {
            $data = $request->validate(['due_date' => 'required|date_format:Y-m-d']);
            DB::transaction(function () use ($row, $data, $request) {
                $plan = CustomerScheme::lockForUpdate()->findOrFail($row->customer_scheme_id);
                $item = SchemeInstallment::lockForUpdate()->findOrFail($row->id);
                abort_unless($plan->status === 'active' && $item->status !== 'paid', 409);
                $date = $data['due_date'];
                $before = $plan->installments()->where('installment_number','<',$item->installment_number)->max('due_date') ?? $plan->start_date?->toDateString();
                $after = $plan->installments()->where('installment_number','>',$item->installment_number)->min('due_date');
                if (($before && ($date < $before || ($item->installment_number > 1 && $date === $before))) || ($after && $date >= $after)) {
                    throw ValidationException::withMessages(['due_date' => 'Choose a date within this installment period.']);
                }
                $today = today()->toDateString();
                $item->update(['due_date'=>$date,'status'=>$date < $today ? 'overdue' : ($date === $today ? 'due' : 'upcoming')]);
                if (!$after) {
                    $plan->update(['maturity_date'=>$date]);
                }
                AuditLog::record($request, 'installment.rescheduled', $item);
            });
            return to_route('admin.installments.index')->with('success','Installment date updated.');
        }
        return $this->save($request, $module, $row);
    }

    private function save(Request $request, string $module, $row)
    {
        $creating = !$row->exists;
        $contact = ['name'=>'required|string|max:150','phone'=>'required|string|max:20'];
        $order = ['sort_order'=>'required|integer|min:0'];
        $rules = match ($module) {
            'customers' => [
                'name'=>'required|string|max:150',
                'phone'=>['required','string','regex:/^\+?[0-9]{7,19}$/', Rule::unique('users')->ignore($row)],
                'email'=>['required','email','max:190', Rule::unique('users')->ignore($row)],
                'address'=>'nullable|string|max:2000','date_of_birth'=>'nullable|date|before_or_equal:today',
                'anniversary_date'=>'nullable|date',
            ] + ($creating && !config('mobile.enabled') ? ['password'=>'required|string|min:8|confirmed'] : []),
            'enquiries' => $contact + ['email'=>'nullable|email','scheme_id'=>'nullable|exists:schemes,id',
                'message'=>'nullable|string|max:4000','status'=>'required|in:new,contacted,closed'],
            'exchanges' => $contact + ['metal'=>'required|in:gold,silver','estimated_weight'=>'nullable|numeric|between:0,9999999',
                'purity'=>'nullable|string|max:40','image'=>'nullable|image|max:4096'],
            'subscribers' => ['email'=>['required','email','max:190',Rule::unique('newsletter_subscribers')->ignore($row)]],
            'categories' => $order + ['name'=>'required|string|max:120','image'=>'nullable|image|max:4096',
                'parent_id'=>['nullable','integer',Rule::notIn([$row->id]),Rule::exists('product_categories','id')->whereNull('parent_id')]],
            'banners' => $order + ['eyebrow'=>'nullable|string|max:120','title'=>'required|string|max:180',
                'subtitle'=>'nullable|string|max:1000','button_label'=>'nullable|string|max:80',
                'button_url'=>['nullable','string','max:500','regex:~^(?:/(?!/)|https?://)~i'],'image'=>'nullable|image|max:8192'],
            'stories' => $order + ['customer_name'=>'required|string|max:120','quote'=>'required|string|max:1000',
                'rating'=>'required|integer|between:1,5','location'=>'nullable|string|max:120'],
            'promises' => $order + ['title'=>'required|string|max:120','icon'=>'nullable|string|max:20','description'=>'nullable|string|max:500'],
            'payments' => ['remarks'=>'nullable|string|max:2000'],
            'enrolments' => ['admin_notes'=>'nullable|string|max:2000'],
        };
        $data = $request->validate($rules);
        if ($module === 'categories' && !empty($data['parent_id']) && $row->children()->exists()) {
            throw ValidationException::withMessages(['parent_id'=>'Move the child categories before changing this parent.']);
        }
        if ($module === 'customers') {
            $row->role = 'customer';
            if (config('mobile.enabled')) {
                if ($creating) {
                    $row->password = \Illuminate\Support\Str::random(48);
                } else {
                    $row->fill($data);
                    if ($row->isDirty('phone') || (in_array($row->kyc_status, ['pending', 'verified'], true)
                        && $row->isDirty(['name', 'date_of_birth', 'address']))) {
                        throw ValidationException::withMessages(['phone' => 'Mobile and verified identity details cannot be changed here.']);
                    }
                }
            }
            if ($row->getOriginal('email') !== $data['email']) $row->email_verified_at = null;
        }
        if (in_array($module, ['customers','subscribers','categories','banners','stories','promises'], true)) {
            $data['is_active'] = $request->boolean('is_active');
        }
        if (isset($data['image'])) {
            $data['image_path'] = $data['image']->store($module, 'public');
            unset($data['image']);
        }
        $row->fill($data)->save();
        AuditLog::record($request, $module.($creating ? '.created' : '.updated'), $row);
        return redirect($this->listUrl($module))->with('success', $creating ? 'Record created.' : 'Changes saved.');
    }
}

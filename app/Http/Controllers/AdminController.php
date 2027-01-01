<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CustomerScheme;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Scheme;
use App\Models\SchemeEnquiry;
use App\Models\SchemeInstallment;
use App\Models\ExchangeEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    private function authorizeStaff(): void { abort_unless(in_array(auth()->user()->role, ['admin', 'staff'], true), 403); }

    public function dashboard()
    {
        $this->authorizeStaff();
        $stats = ['customers' => \App\Models\User::where('role', 'customer')->count(), 'schemes' => Scheme::count(), 'active' => CustomerScheme::where('status', 'active')->count(), 'pending' => SchemeInstallment::whereIn('status', ['due', 'overdue'])->count(), 'collections' => Payment::where('status', 'paid')->sum('amount'), 'enquiries' => SchemeEnquiry::where('status', 'new')->count()];
        return view('admin.dashboard', compact('stats'));
    }

    public function ajaxList(Request $request)
    {
        $this->authorizeStaff();
        abort_unless($request->user()->is_active, 403);
        $request->validate([
            'draw' => 'integer|min:0',
            'start' => 'integer|min:0|max:2147483647',
            'length' => 'integer|min:1|max:1500',
            'order.0.column' => 'integer|between:0,5',
            'order.0.dir' => 'in:asc,desc',
            'search.value' => 'nullable|string|max:200',
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $columns = ['id', 'action', 'ip_address', 'details->city', 'details->user_agent', 'created_at'];
        $sort = $columns[$request->integer('order.0.column', 0)];
        $direction = $request->input('order.0.dir', 'desc');
        $start = $request->integer('start');
        $query = AuditLog::query();
        $total = $query->count();
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }
        if ($request->filled('search.value')) {
            $pattern = '%'.$request->input('search.value').'%';
            $query->where(function ($match) use ($pattern) {
                $match->whereRaw("replace(replace(action, '.', ' '), '_', ' ') like ?", [$pattern])
                    ->orWhere('details->actor', 'like', $pattern)
                    ->orWhere('details->subject_label', 'like', $pattern)
                    ->orWhere('subject_id', 'like', $pattern)
                    ->orWhere('ip_address', 'like', $pattern)
                    ->orWhere('details->city', 'like', $pattern)
                    ->orWhere('details->user_agent', 'like', $pattern)
                    ->orWhere('created_at', 'like', $pattern);
            });
        }
        $filtered = $request->filled('date') || $request->filled('search.value') ? $query->count() : $total;
        $query->orderBy($sort, $direction);
        if ($sort !== 'id') {
            $query->orderByDesc('id');
        }
        $rows = $query->offset($start)->limit($request->integer('length', 10))->get()
            ->map(fn (AuditLog $event, int $index) => [
                'id' => $start + $index + 1,
                'activity' => $event->activityLabel(),
                'actor' => $event->details['actor'] ?? null,
                'ip_address' => $event->ip_address ?: '—',
                'city' => $event->details['city'] ?? '—',
                'user_agent' => $event->details['user_agent'] ?? '—',
                'created_at' => $event->created_at?->format('Y-m-d H:i:s') ?? '—',
            ]);

        return response()->json([
            'draw' => $request->integer('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $rows,
        ]);
    }

    public function createScheme()
    {
        $this->authorizeStaff();
        return view('admin.schemes.create', ['scheme' => new Scheme()]);
    }

    public function editScheme(Scheme $scheme)
    {
        $this->authorizeStaff();
        return view('admin.schemes.edit', compact('scheme'));
    }

    private function schemeData(Request $request): array
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'summary' => ['nullable', 'string'], 'duration_months' => ['required', 'integer', 'between:1,60'], 'monthly_amount' => ['nullable', 'numeric', 'min:1'], 'due_day' => ['required', 'integer', 'between:1,28'], 'company_benefit' => ['nullable', 'string'], 'terms' => ['nullable', 'string']]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    public function updateScheme(Request $request, Scheme $scheme)
    {
        $this->authorizeStaff();
        $scheme->update($this->schemeData($request));
        AuditLog::record($request, 'scheme.updated', $scheme);

        return to_route('admin.schemes.index')->with('success', 'Scheme updated.');
    }

    public function saveScheme(Request $request)
    {
        $this->authorizeStaff();
        $data = $this->schemeData($request);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $scheme = Scheme::create($data);
        AuditLog::record($request, 'scheme.created', $scheme);
        return to_route('admin.schemes.index')->with('success', 'Scheme created.');
    }

    public function activate(Request $request, CustomerScheme $customerScheme)
    {
        $this->authorizeStaff();
        abort_unless($customerScheme->status === 'pending', 404);
        $data = $request->validate(['start_date' => ['required', 'date'], 'monthly_amount' => ['required', 'numeric', 'decimal:0,2', 'between:1,10000000'], 'admin_notes' => ['nullable', 'string']]);
        DB::transaction(function () use ($request, $customerScheme, $data) {
            $customerScheme = CustomerScheme::lockForUpdate()->findOrFail($customerScheme->id);
            if (config('mobile.enabled') && !\App\Models\User::lockForUpdate()->findOrFail($customerScheme->user_id)->canEnrol()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['customer' => 'Approve customer KYC before activation.']);
            }
            abort_unless($customerScheme->status === 'pending', 409, 'This enrollment has already been reviewed.');
            abort_unless($customerScheme->installments()->where('installment_number', 1)->where('status', 'paid')->exists(), 422, 'The first installment must be paid before activation.');
            $data['monthly_amount'] = $customerScheme->scheme->monthly_amount ?? $data['monthly_amount'];
            $scheme = $customerScheme->scheme;
            $start = \Illuminate\Support\Carbon::parse($data['start_date']);
            $firstDueMonth = $start->copy()->startOfMonth();
            if ($scheme->due_day < $start->day) $firstDueMonth->addMonth();
            $lastDue = $firstDueMonth->copy()->addMonths($scheme->duration_months - 1)->day($scheme->due_day);
            $customerScheme->update(['status' => 'active', 'monthly_amount' => $data['monthly_amount'], 'start_date' => $start->toDateString(), 'maturity_date' => $lastDue->toDateString(), 'admin_notes' => $data['admin_notes'] ?? null]);
            for ($i = 1; $i < $scheme->duration_months; $i++) {
                $dueMonth = $firstDueMonth->copy()->addMonths($i);
                $due = $dueMonth->day(min($scheme->due_day, $dueMonth->daysInMonth));
                $status = $due->lt(today()) ? 'overdue' : ($due->isToday() ? 'due' : 'upcoming');
                SchemeInstallment::firstOrCreate(['customer_scheme_id' => $customerScheme->id, 'installment_number' => $i + 1], ['due_date' => $due, 'amount' => $data['monthly_amount'], 'status' => $status]);
            }
            AuditLog::record($request, 'enrollment.activated', $customerScheme);
        });
        return to_route('admin.enrolments.index')->with('success', 'Enrollment activated and installment calendar created.');
    }

    public function cashPayment(Request $request, SchemeInstallment $installment)
    {
        $this->authorizeStaff();
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'remarks' => ['nullable', 'string'],
        ]);
        $payment = DB::transaction(function () use ($request, $installment, $data) {
            $enrollment = CustomerScheme::lockForUpdate()->findOrFail($installment->customer_scheme_id);
            $installment = $enrollment->installments()->whereKey($installment->id)->lockForUpdate()->firstOrFail();
            if ($installment->status === 'paid') {
                throw ValidationException::withMessages(['installment' => 'This installment is already paid. No additional payment was recorded.']);
            }
            if (!in_array($enrollment->status, ['pending', 'active'], true)) {
                throw ValidationException::withMessages(['installment' => 'This enrollment is not available for payment.']);
            }
            if (round((float) $data['amount'], 2) !== round((float) $installment->amount, 2)) {
                throw ValidationException::withMessages(['amount' => 'Enter the full installment amount of ₹'.number_format((float) $installment->amount, 2).'.']);
            }
            $payment = Payment::create(['scheme_installment_id' => $installment->id, 'recorded_by' => $request->user()->id, 'receipt_number' => 'GP-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)), 'amount' => $data['amount'], 'mode' => 'cash', 'status' => 'paid', 'paid_at' => $data['paid_at'], 'remarks' => $data['remarks'] ?? null]);
            $installment->update(['status' => 'paid']);
            CustomerScheme::whereKey($enrollment->id)->readyToComplete()->update(['status' => 'completed']);
            \App\Models\CustomerNotification::firstOrCreate(['dedupe_key' => 'payment-'.$payment->id], ['user_id' => $installment->customerScheme->user_id, 'type' => 'payment_success', 'title' => 'Payment received', 'message' => 'We recorded your cash installment of ₹'.number_format((float) $payment->amount, 2).'. Receipt '.$payment->receipt_number.'.']);
            AuditLog::record($request, 'cash_payment.recorded', $payment);
            return $payment;
        });
        return to_route('admin.payments.index')
            ->with('cash_receipt_id', $payment->id)
            ->with('success', 'Cash payment recorded. Receipt number is '.$payment->receipt_number.'.');
    }

    public function createOffer()
    {
        $this->authorizeStaff();
        return view('admin.offers.create', ['offer' => new Offer()]);
    }

    public function editOffer(Offer $offer)
    {
        $this->authorizeStaff();
        return view('admin.offers.edit', compact('offer'));
    }

    private function offerData(Request $request): array
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:150'], 'description' => ['nullable', 'string'], 'occasion' => ['nullable', 'string', 'max:80'], 'discount_type' => ['nullable', 'string', 'max:40'], 'discount_value' => ['nullable', 'numeric', 'min:0'], 'starts_at' => ['nullable', 'date'], 'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at']]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    public function updateOffer(Request $request, Offer $offer)
    {
        $this->authorizeStaff();
        $offer->update($this->offerData($request));
        AuditLog::record($request, 'offer.updated', $offer);

        return to_route('admin.offers.index')->with('success', 'Offer updated.');
    }

    public function saveOffer(Request $request)
    {
        $this->authorizeStaff();
        $data = $this->offerData($request);
        $offer = Offer::create($data);
        AuditLog::record($request, 'offer.created', $offer);
        if ($data['is_active']) {
            foreach (\App\Models\User::where('role', 'customer')->select('id')->cursor() as $customer) {
                \App\Models\CustomerNotification::firstOrCreate(['dedupe_key' => 'offer-'.$customer->id.'-'.Str::slug($data['title']).'-'.now()->format('YmdHis')], ['user_id' => $customer->id, 'type' => 'offer', 'title' => 'A new Gopinath offer', 'message' => $data['title'].(!empty($data['description']) ? ': '.$data['description'] : '')]);
            }
        }
        return to_route('admin.offers.index')->with('success', 'Offer saved.');
    }

    public function payments(Request $request)
    {
        $this->authorizeStaff();
        if (!$request->boolean('csv')) {
            return app(AdminListController::class)->index($request, 'payments');
        }
        $query = Payment::with('installment.customerScheme.user', 'installment.customerScheme.scheme')->latest('created_at');
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        if ($request->filled('mode')) $query->where('mode', $request->input('mode'));
        if ($request->filled('from')) $query->whereDate('created_at', '>=', $request->date('from'));
        if ($request->filled('to')) $query->whereDate('created_at', '<=', $request->date('to'));
        AuditLog::record($request, 'payments.csv_export.requested');
        $rows = $query->lazy(500);
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Receipt', 'Customer', 'Mobile', 'Scheme', 'Installment', 'Amount', 'Mode', 'Status', 'Paid at', 'Transaction ID']);
            foreach ($rows as $payment) fputcsv($out, [$payment->receipt_number, $payment->installment->customerScheme->user->name, $payment->installment->customerScheme->user->phone, $payment->installment->customerScheme->scheme->name, $payment->installment->installment_number, $payment->amount, $payment->mode, $payment->status, $payment->paid_at, $payment->transaction_id]);
            fclose($out);
        }, 'gopinath-payments.csv', ['Content-Type' => 'text/csv']);
    }

    public function toggleCustomer(Request $request, \App\Models\User $user)
    {
        $this->authorizeStaff();
        abort_unless($user->role === 'customer', 404);
        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record($request, 'customer.status.toggled', $user);
        return back()->with('success', 'Customer account status updated.');
    }

    public function editExchange(ExchangeEnquiry $exchange)
    {
        $this->authorizeStaff();
        return view('admin.exchanges.edit', compact('exchange'));
    }

    public function updateExchange(Request $request, ExchangeEnquiry $exchange)
    {
        $this->authorizeStaff();
        $data = $request->validate(['status' => ['required', 'in:new,contacted,assessed,closed'], 'staff_remarks' => ['nullable', 'string'], 'final_valuation' => ['nullable', 'numeric', 'min:0']]);
        $exchange->update($data);
        AuditLog::record($request, 'exchange_enquiry.updated', $exchange);
        return to_route('admin.exchanges.index')->with('success', 'Exchange enquiry updated.');
    }
}

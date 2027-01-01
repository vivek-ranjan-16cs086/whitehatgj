<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminListController extends Controller
{
    public const CONTENT = ['products', 'categories', 'banners', 'promises', 'stories', 'locations', 'subscribers'];

    // Only these columns may be selected, searched and sorted by the browser.
    public const MODULES = [
        'offers' => ['Offers', 'offers', [
            'Title' => 'r.title',
            'Occasion' => 'r.occasion',
            'Starts' => 'r.starts_at',
            'Ends' => 'r.ends_at',
            'Description' => 'r.description',
            'Status' => 'r.is_active',
        ]],
        'schemes' => ['Savings plans', 'schemes', [
            'Plan name' => 'r.name',
            'Months' => 'r.duration_months',
            'Monthly amount' => 'r.monthly_amount',
            'Enrollments' => 'counts.total',
            'Summary' => 'r.summary',
            'Status' => 'r.is_active',
        ]],
        'customers' => ['Customers', 'users', [
            'Name' => 'r.name',
            'Mobile' => 'r.phone',
            'Email' => 'r.email',
            'Address' => 'r.address',
            'Birth date' => 'r.date_of_birth',
            'Anniversary' => 'r.anniversary_date',
            'Plans' => 'counts.total',
            'Status' => 'r.is_active',
        ]],
        'enquiries' => ['Customer enquiries', 'scheme_enquiries', [
            'Name' => 'r.name',
            'Phone' => 'r.phone',
            'Email' => 'r.email',
            'Plan' => 's.name',
            'Message' => 'r.message',
            'Status' => 'r.status',
        ]],
        'exchanges' => ['Exchange enquiries', 'exchange_enquiries', [
            'Name' => 'r.name',
            'Phone' => 'r.phone',
            'Metal' => 'r.metal',
            'Weight (g)' => 'r.estimated_weight',
            'Purity' => 'r.purity',
            'Valuation' => 'r.final_valuation',
            'Status' => 'r.status',
        ]],
        'enrolments' => ['Enrollments', 'customer_schemes', [
            'Customer' => 'u.name',
            'Mobile' => 'u.phone',
            'Plan' => 's.name',
            'Monthly amount' => 'r.monthly_amount',
            'Start date' => 'r.start_date',
            'Maturity' => 'r.maturity_date',
            'Status' => 'r.status',
        ]],
        'installments' => ['Installments', 'scheme_installments', [
            'Customer' => 'u.name',
            'Mobile' => 'u.phone',
            'Plan' => 's.name',
            'Installment' => 'r.installment_number',
            'Due date' => 'r.due_date',
            'Amount' => 'r.amount',
            'Status' => 'r.status',
        ]],
        'payments' => ['Payments', 'payments', [
            'Receipt' => 'r.receipt_number',
            'Customer' => 'u.name',
            'Plan' => 's.name',
            'Installment' => 'i.installment_number',
            'Mode' => 'r.mode',
            'Amount' => 'r.amount',
            'Paid at' => 'r.paid_at',
            'Status' => 'r.status',
        ]],
        'products' => ['Catalogue items', 'products', [
            'Name' => 'r.name',
            'SKU' => 'r.sku',
            'Category' => 'c.name',
            'Metal' => 'r.metal',
            'Price' => 'r.price',
            'Order' => 'r.sort_order',
            'Status' => 'r.is_active',
        ]],
        'categories' => ['Categories', 'product_categories', [
            'Name' => 'r.name',
            'Parent' => 'c.name',
            'Slug' => 'r.slug',
            'Order' => 'r.sort_order',
            'Status' => 'r.is_active',
        ]],
        'banners' => ['Hero slides', 'home_banners', [
            'Title' => 'r.title',
            'Subtitle' => 'r.subtitle',
            'Button' => 'r.button_label',
            'Order' => 'r.sort_order',
            'Status' => 'r.is_active',
        ]],
        'promises' => ['Trust promises', 'store_promises', [
            'Title' => 'r.title',
            'Description' => 'r.description',
            'Order' => 'r.sort_order',
            'Status' => 'r.is_active',
        ]],
        'stories' => ['Customer stories', 'customer_stories', [
            'Customer' => 'r.customer_name',
            'Quote' => 'r.quote',
            'Rating' => 'r.rating',
            'Location' => 'r.location',
            'Order' => 'r.sort_order',
            'Status' => 'r.is_active',
        ]],
        'locations' => ['Showrooms', 'store_locations', [
            'Name' => 'r.name',
            'Address' => 'r.address',
            'City' => 'r.city',
            'Phone' => 'r.phone',
            'Hours' => 'r.hours',
            'Status' => 'r.is_active',
        ]],
        'subscribers' => ['Subscribers', 'newsletter_subscribers', [
            'Email' => 'r.email',
            'Subscribed' => 'r.created_at',
            'Status' => 'r.is_active',
        ]],
    ];

    public function index(Request $request, string $module = 'products')
    {
        $this->authorizeList($request, $module);
        [$caption, , $fields] = self::MODULES[$module];
        $content = in_array($module, self::CONTENT, true);
        $createUrl = route("admin.$module.add");
        $headers = ['Sl No.', ...array_keys($fields), 'Action'];
        $url = route("admin.$module.ajax-list");
        $schemes = $module === 'installments' ? DB::table('schemes')->orderBy('name')->get(['id','name']) : [];
        $filters = $request->validate([
            'customer' => 'nullable|string|max:150', 'scheme' => 'nullable|integer',
            'mode' => 'nullable|in:cash,online', 'status' => 'nullable|string|max:30',
            'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d',
        ]);
        return view($content ? 'admin.content' : "admin.$module", compact(
            'module', 'caption', 'headers', 'url', 'createUrl', 'schemes', 'filters'
        ));
    }

    private function authorizeList(Request $request, string $module): void
    {
        abort_unless($request->user()->is_active && in_array($request->user()->role, ['admin','staff'], true), 403);
        abort_unless(isset(self::MODULES[$module]), 404);
    }

    private function records(string $module): Builder
    {
        $query = DB::table(self::MODULES[$module][1].' as r');
        if (in_array($module, ['customers', 'schemes'], true)) {
            $key = $module === 'customers' ? 'user_id' : 'scheme_id';
            $counts = DB::table('customer_schemes')->select($key)->selectRaw('count(*) as total')->groupBy($key);
            $query->leftJoinSub($counts, 'counts', "counts.$key", '=', 'r.id');
            if ($module === 'customers') {
                $query->where('r.role', 'customer');
            }
        }
        if ($module === 'payments') {
            $query->join('scheme_installments as i', 'i.id', '=', 'r.scheme_installment_id');
        }
        if (in_array($module, ['payments','installments','enrolments'], true)) {
            $enrollment = 'r';
            if ($module !== 'enrolments') {
                $query->join('customer_schemes as e', 'e.id', '=', $module === 'payments' ? 'i.customer_scheme_id' : 'r.customer_scheme_id');
                $enrollment = 'e';
            }
            $query->join('users as u', 'u.id', '=', "$enrollment.user_id")
                ->join('schemes as s', 's.id', '=', "$enrollment.scheme_id");
        }
        return match ($module) {
            'enquiries' => $query->leftJoin('schemes as s', 's.id', '=', 'r.scheme_id'),
            'products' => $query->leftJoin('product_categories as c', 'c.id', '=', 'r.category_id'),
            'categories' => $query->leftJoin('product_categories as c', 'c.id', '=', 'r.parent_id'),
            default => $query,
        };
    }

    public function ajax(Request $request, string $module)
    {
        $this->authorizeList($request, $module);
        $fields = array_values(self::MODULES[$module][2]);
        $request->validate([
            'draw' => 'integer|min:0', 'start' => 'integer|between:0,2147483647',
            'length' => 'integer|between:1,1500', 'order.0.column' => 'integer|between:0,'.count($fields),
            'order.0.dir' => 'in:asc,desc', 'search.value' => 'nullable|string|max:200',
            'date' => 'nullable|date_format:Y-m-d', 'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d', 'customer' => 'nullable|string|max:150',
            'scheme' => 'nullable|integer', 'mode' => 'nullable|in:cash,online', 'status' => 'nullable|string|max:30',
        ]);
        $query = $this->records($module);
        $total = $query->count();
        $date = $module === 'installments' ? 'r.due_date' : 'r.created_at';
        foreach (['date' => '=', 'from' => '>=', 'to' => '<='] as $key => $op) {
            if ($request->filled($key)) {
                $query->whereDate($date, $op, $request->input($key));
            }
        }
        if ($request->filled('status') && in_array('r.status', $fields, true)) {
            if ($module === 'installments' && $request->input('status') === 'outstanding') {
                $query->whereIn('r.status', ['due', 'overdue']);
            } else {
                $query->where('r.status', $request->input('status'));
            }
        }
        if ($module === 'installments') {
            if ($request->filled('customer')) {
                $term = '%'.$request->input('customer').'%';
                $query->where(fn ($q) => $q->where('u.name','like',$term)->orWhere('u.phone','like',$term));
            }
            if ($request->filled('scheme')) {
                $query->where('s.id', $request->integer('scheme'));
            }
            if ($request->filled('mode')) {
                $query->whereExists(fn ($q) => $q->from('payments')->whereColumn('scheme_installment_id','r.id')
                    ->where('mode',$request->input('mode'))->where('status','paid'));
            }
        } elseif ($module === 'payments' && $request->filled('mode')) {
            $query->where('r.mode', $request->input('mode'));
        }
        if ($request->filled('search.value')) {
            $term = $request->input('search.value');
            $query->where(function ($q) use ($fields, $term) {
                foreach ($fields as $field) {
                    if ($field === 'r.is_active') {
                        if (in_array(strtolower($term), ['active','inactive'], true)) {
                            $q->orWhere($field, strtolower($term) === 'active');
                        }
                    } else {
                        $q->orWhere($field, 'like', "%$term%");
                    }
                }
            });
        }

        $filtered = $request->anyFilled(['date','from','to','status','mode','scheme','customer','search.value'])
            ? $query->count() : $total;
        $sort = $request->integer('order.0.column');
        $query->orderBy($sort ? $fields[$sort - 1] : 'r.id', $request->input('order.0.dir','desc'));
        if ($sort) {
            $query->orderByDesc('r.id');
        }
        $query->select('r.id');
        foreach ($fields as $i => $field) {
            $query->addSelect("$field as col$i");
        }
        if ($module === 'installments') {
            $query->addSelect('e.status as enrollment_status');
        }
        if ($module === 'exchanges') {
            $query->addSelect('r.image_path');
        }
        $start = $request->integer('start');
        $records = $query->offset($start)->limit($request->integer('length', 10))->get();
        $data = $records->map(function ($record, $index) use ($fields, $module, $start) {
            $row = [$start + $index + 1];
            foreach ($fields as $i => $field) {
                $value = $record->{"col$i"};
                $row[] = match ($field) {
                    'r.is_active' => $value ? 'Active' : 'Inactive',
                    'r.status' => ucfirst($value),
                    'counts.total' => $value ?? 0,
                    'r.amount', 'r.monthly_amount', 'r.price', 'r.final_valuation' => $value === null ? '—' : '₹'.number_format($value, 2),
                    default => $value ?? '—',
                };
            }
            $row[] = $this->actions($module, $record, end($row));
            return $row;
        });
        return response()->json(['draw' => $request->integer('draw'), 'recordsTotal' => $total,
            'recordsFiltered' => $filtered, 'data' => $data]);
    }

    private function actions(string $module, object $record, string $status): array
    {
        $id = $record->id;
        $edit = route("admin.$module.edit", $id);
        $buttons = [['Edit', $edit]];
        if (in_array($module, ['categories','products'], true)) {
            $buttons[] = ['Delete', route("admin.$module.destroy", $id), 'DELETE'];
        }
        if ($module === 'customers') {
            $buttons[] = [$status === 'Active' ? 'Block' : 'Reactivate', route('admin.customers.status', $id), 'POST'];
            if (config('mobile.enabled')) {
                $buttons[] = ['KYC', '#kyc-popup-'.$id];
            }
        }
        if ($module === 'payments' && $status === 'Paid') {
            $buttons[] = ['Receipt', route('admin.payments.receipt', $id)];
        }
        if ($module === 'installments') {
            if ($status === 'Paid' || $record->enrollment_status !== 'active') {
                return [];
            }
            $buttons[] = ['Record cash', route('admin.payments.add', ['installment' => $id])];
        }
        if ($module === 'exchanges' && $record->image_path) {
            $buttons[] = ['Photo', asset('storage/'.$record->image_path)];
        }
        return $buttons;
    }
}

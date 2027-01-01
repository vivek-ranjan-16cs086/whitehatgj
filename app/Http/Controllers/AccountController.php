<?php

namespace App\Http\Controllers;

use App\Models\CustomerScheme;
use App\Models\Scheme;
use App\Models\SchemeSelection;
use App\Models\SchemeEnquiry;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function registerForm() { return view('account.register'); }
    public function loginForm() { return view('account.login'); }

    public function createCustomer(Request $request): User
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'], 'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'], 'address' => ['required', 'string', 'max:2000'],
            'date_of_birth' => ['required', 'date'], 'marital_status' => ['required', 'in:married,unmarried'],
            'anniversary_date' => ['nullable', 'required_if:marital_status,married', 'date'], 'password' => ['required', 'string', 'confirmed', 'min:8', 'max:72'],
        ]);
        if ($data['marital_status'] !== 'married') $data['anniversary_date'] = null;
        return User::create($data);
    }

    public function register(Request $request)
    {
        $user = $this->createCustomer($request);
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        return redirect()->route('account.dashboard')->with('success', 'Your account is ready.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['phone' => ['required', 'string'], 'password' => ['required', 'string']]);
        $staffLogin = $request->routeIs('admin.login.submit');
        Auth::shouldUse($staffLogin ? 'admin' : 'web');
        if (! Auth::attemptWhen(
            ['phone' => $credentials['phone'], 'password' => $credentials['password'], 'is_active' => true],
            fn (User $user) => $staffLogin
                ? in_array($user->role, ['admin', 'staff'], true)
                : $user->role === 'customer',
            $request->boolean('remember')
        )) {
            return back()->withErrors(['phone' => 'Those details could not be verified.'])->onlyInput('phone');
        }
        $request->session()->regenerate();
        if ($staffLogin) {
            AuditLog::record($request, 'admin.signed_in');
            $request->session()->flash('success', 'You have successfully logged in!');
        }
        $request->session()->forget('url.intended');
        return redirect()->route($staffLogin ? 'admin.dashboard' : 'account.dashboard');
    }

    public function logout(Request $request)
    {
        $actor = $request->user();
        Auth::logout();
        $request->session()->regenerate(true);
        if (in_array($actor->role, ['admin', 'staff'], true)) {
            AuditLog::record($request, 'admin.signed_out', actor: $actor);
        }
        return redirect()->route($request->routeIs('admin.logout') ? 'admin.login' : 'home');
    }

    public function selectScheme(Request $request)
    {
        SchemeSelection::fromRequest($request)->rememberFor($request->user());
        return to_route('account.dashboard');
    }

    public function clearSelection(Request $request)
    {
        SchemeSelection::whereKey($request->user()->id)->delete();
        return to_route('account.dashboard');
    }

    public function dashboard()
    {
        $schemes = auth()->user()->customerSchemes()->with(['scheme', 'installments.payments'])->latest()->get();
        $selection = config('mobile.enabled')
            ? SchemeSelection::with('scheme')->whereHas('scheme', fn ($query) => $query->where('is_active', true))->find(auth()->id())
            : null;
        $openIds = $schemes->whereIn('status', ['active', 'pending'])->pluck('scheme_id');
        if ($selection && $openIds->contains($selection->scheme_id)) {
            $schemes = $schemes->sortByDesc(fn ($plan) => $plan->scheme_id == $selection->scheme_id && in_array($plan->status, ['active', 'pending'], true));
            $selection = null;
        }
        $online = config('services.razorpay.key') && config('services.razorpay.secret');
        $active = $schemes->where('status', 'active');
        $next = $active->flatMap->installments->reject(fn ($item) => $item->status === 'paid')->sortBy('due_date')->first();
        $totalPaid = $schemes->flatMap->installments->where('status', 'paid')->sum('amount');
        $available = Scheme::where('is_active', true)->whereNotIn('id', $openIds)
            ->when($selection, fn ($query) => $query->where('id', '!=', $selection->scheme_id))
            ->orderBy('duration_months')->take(3)->get();
        return view('account.dashboard', compact('schemes', 'active', 'next', 'totalPaid', 'available', 'selection', 'online'));
    }

    public function paymentOptions(Request $request, CustomerScheme $enrolment)
    {
        abort_unless($enrolment->user_id === $request->user()->id, 404);
        $request->validate(['installment' => 'sometimes|integer|min:1']);
        $installment = null;
        if (in_array($enrolment->status, ['pending', 'active'], true)) {
            $unpaid = $enrolment->installments()->where('status', '!=', 'paid')
                ->whereDate('due_date', '<=', today())->orderBy('due_date');
            $installment = $request->filled('installment')
                ? $unpaid->findOrFail($request->integer('installment'))
                : $unpaid->first();
        }
        $online = config('services.razorpay.key') && config('services.razorpay.secret');
        return view('account.payment-options', compact('enrolment', 'installment', 'online'));
    }

    public function joinScheme(Scheme $scheme)
    {
        abort_unless($scheme->is_active, 404);
        return redirect()->to(route('schemes.show', $scheme).'#enrol-heading');
    }

    public function enroll(Request $request, Scheme $scheme)
    {
        abort_unless($scheme->is_active, 404);
        $amount = $scheme->monthly_amount ?? $request->validate([
            'monthly_amount' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:10000000'],
        ])['monthly_amount'];

        $created = DB::transaction(function () use ($request, $scheme, $amount) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $enrolments = $user->customerSchemes()->where('scheme_id', $scheme->id);
            if (config('mobile.enabled')) {
                SchemeSelection::whereKey($user->id)->where('scheme_id', $scheme->id)->delete();
            }
            if ((clone $enrolments)->whereIn('status', ['pending', 'active'])->exists()) {
                return false;
            }

            $enrolment = $user->customerSchemes()->create([
                'scheme_id' => $scheme->id,
                'monthly_amount' => $amount,
                'status' => 'pending',
            ]);
            $enrolment->installments()->create(['installment_number' => 1, 'due_date' => today(), 'amount' => $amount, 'status' => 'due']);

            return true;
        });

        if (!$created) {
            return redirect()->route('account.dashboard')->with('success', 'You already have an enrolment for this plan.');
        }
        return redirect()->route('account.dashboard')->with('success', 'Your enrollment request was sent. The store will confirm your start date and plan terms.');
    }

    public function pay(Request $request, \App\Models\SchemeInstallment $installment)
    {
        abort_unless($installment->customerScheme->user_id === $request->user()->id, 404);
        if ($installment->status === 'paid') return back()->with('success', 'This installment is already recorded as paid.');
        abort_unless(in_array($installment->customerScheme->status, ['pending', 'active'], true), 422, 'This enrollment is not available for payment.');
        abort_unless($installment->isPayable(), 422, 'This installment is not due yet.');
        $key = config('services.razorpay.key');
        $secret = config('services.razorpay.secret');
        if (! $key || ! $secret) return back()->with('error', 'Online payments are not configured yet. Please contact the store to pay in person. No payment has been taken.');

        $response = Http::withBasicAuth($key, $secret)->post('https://api.razorpay.com/v1/orders', [
            'amount' => (int) round(((float) $installment->amount) * 100),
            'currency' => 'INR',
            'receipt' => 'GP-'.Str::upper(Str::random(18)),
            'notes' => ['installment_id' => (string) $installment->id, 'customer_id' => (string) $request->user()->id],
        ]);
        if (! $response->successful() || ! $response->json('id')) return back()->with('error', 'The payment service could not start checkout. Please try again or contact the store.');

        $payment = \App\Models\Payment::create([
            'scheme_installment_id' => $installment->id,
            'receipt_number' => 'GP-PENDING-'.Str::upper(Str::random(12)),
            'gateway_order_id' => $response->json('id'),
            'amount' => $installment->amount,
            'mode' => 'online',
            'status' => 'pending',
        ]);
        return view('account.checkout', ['payment' => $payment, 'key' => $key, 'order' => $response->json()]);
    }

    public function confirmPayment(Request $request, \App\Models\Payment $payment)
    {
        abort_unless($payment->installment->customerScheme->user_id === $request->user()->id, 404);
        $data = $request->validate(['razorpay_payment_id' => ['required', 'string'], 'razorpay_order_id' => ['required', 'string'], 'razorpay_signature' => ['required', 'string']]);
        abort_unless($payment->mode === 'online' && $payment->gateway_order_id && hash_equals($payment->gateway_order_id, $data['razorpay_order_id']), 422, 'Payment order mismatch.');
        $expected = hash_hmac('sha256', $data['razorpay_order_id'].'|'.$data['razorpay_payment_id'], (string) config('services.razorpay.secret'));
        abort_unless(hash_equals($expected, $data['razorpay_signature']), 422, 'Payment signature could not be verified.');
        $verified = Http::withBasicAuth((string) config('services.razorpay.key'), (string) config('services.razorpay.secret'))->get('https://api.razorpay.com/v1/payments/'.$data['razorpay_payment_id']);
        abort_unless($verified->successful() && $verified->json('order_id') === $payment->gateway_order_id && $verified->json('status') === 'captured', 422, 'Payment is not captured yet. If your account was charged, please contact the store before retrying.');
        abort_unless($verified->json('currency') === 'INR' && $verified->json('amount') === (int) round((float) $payment->amount * 100), 422, 'The captured amount or currency does not match this installment.');
        if ($payment->status !== 'paid') {
            \Illuminate\Support\Facades\DB::transaction(function () use ($payment, $data) {
                $installment = $payment->installment;
                $enrollment = \App\Models\CustomerScheme::lockForUpdate()->findOrFail($installment->customer_scheme_id);
                $payment->refresh();
                if ($payment->status === 'paid') {
                    return;
                }
                abort_unless(in_array($enrollment->status, ['pending', 'active'], true) && $installment->refresh()->status !== 'paid', 409, 'This installment already has a payment or the enrollment is closed. Contact the store to reconcile this charge.');
                $payment->update(['status' => 'paid', 'transaction_id' => $data['razorpay_payment_id'], 'receipt_number' => 'GP-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)), 'paid_at' => now()]);
                $payment->installment()->update(['status' => 'paid']);
                \App\Models\CustomerScheme::whereKey($enrollment->id)->readyToComplete()->update(['status' => 'completed']);
                \App\Models\CustomerNotification::firstOrCreate(['dedupe_key' => 'payment-'.$payment->id], ['user_id' => $payment->installment->customerScheme->user_id, 'type' => 'payment_success', 'title' => 'Payment received', 'message' => 'Your online installment of ₹'.number_format((float) $payment->amount, 2).' was received. Receipt '.$payment->receipt_number.'.']);
                \App\Models\AuditLog::create(['user_id' => auth()->id(), 'action' => 'online_payment.confirmed', 'subject_type' => \App\Models\Payment::class, 'subject_id' => $payment->id, 'details' => ['payment_id' => $data['razorpay_payment_id']]]);
            });
        }
        return redirect()->route('receipts.show', $payment)->with('success', 'Payment received. Your receipt is ready.');
    }

    public function receipt(Request $request, \App\Models\Payment $payment)
    {
        $payment->load('installment.customerScheme.user', 'installment.customerScheme.scheme');
        abort_unless($payment->status === 'paid', 404);
        abort_unless($payment->installment->customerScheme->user_id === $request->user()->id || in_array($request->user()->role, ['admin', 'staff'], true), 404);
        return view('account.receipt', compact('payment'));
    }

    public function profile() { return view('account.profile'); }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'phone' => ['required', 'string', 'max:20', 'unique:users,phone,'.$user->id], 'email' => ['nullable', 'email', 'max:190', 'unique:users,email,'.$user->id], 'address' => ['required', 'string', 'max:2000'], 'date_of_birth' => ['required', 'date'], 'marital_status' => ['required', 'in:married,unmarried'], 'anniversary_date' => ['nullable', 'required_if:marital_status,married', 'date']]);
        if ($data['marital_status'] !== 'married') $data['anniversary_date'] = null;
        $user->update($data);
        \App\Models\AuditLog::create(['user_id' => $user->id, 'action' => 'customer.profile.updated', 'subject_type' => \App\Models\User::class, 'subject_id' => $user->id]);
        return back()->with('success', 'Your profile has been updated.');
    }

    public function payments(Request $request)
    {
        $payments = \App\Models\Payment::whereHas('installment.customerScheme', fn ($query) => $query->where('user_id', $request->user()->id))->with('installment.customerScheme.scheme')->latest('paid_at')->paginate(25);
        $plans = $request->user()->customerSchemes()->whereIn('status', ['active', 'completed'])
            ->has('installments')->with(['scheme', 'installments.payments'])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")->latest()->get();
        return view('account.payments', compact('payments', 'plans'));
    }

    public function enquiries(Request $request)
    {
        $enquiries = \App\Models\SchemeEnquiry::where('user_id', $request->user()->id)->with('scheme')->latest()->get();
        return view('account.enquiries', compact('enquiries'));
    }

    public function notifications(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(30);
        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        return view('account.notifications', compact('notifications'));
    }
}

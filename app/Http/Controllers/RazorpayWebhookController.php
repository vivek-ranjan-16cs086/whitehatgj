<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $secret = (string) config('services.razorpay.webhook_secret');
        abort_unless($secret !== '', 503, 'Razorpay webhook is not configured.');
        $signature = (string) $request->header('X-Razorpay-Signature');
        abort_unless($signature !== '' && hash_equals(hash_hmac('sha256', $request->getContent(), $secret), $signature), 401, 'Invalid webhook signature.');

        $event = (string) $request->input('event');
        if (!in_array($event, ['payment.captured', 'order.paid'], true)) {
            return response()->json(['ok' => true]);
        }
        $payment = $request->input('payload.payment.entity');
        $orderId = $payment['order_id'] ?? $request->input('payload.order.entity.id');
        if (!$orderId) return response()->json(['ok' => true]);

        $record = Payment::where('gateway_order_id', $orderId)->first();
        if (!$record || $record->status === 'paid') return response()->json(['ok' => true]);
        abort_unless(($payment['status'] ?? 'captured') === 'captured', 422, 'Payment is not captured.');
        abort_unless(($payment['currency'] ?? 'INR') === 'INR' && (int) ($payment['amount'] ?? 0) === (int) round((float) $record->amount * 100), 422, 'Payment amount mismatch.');

        DB::transaction(function () use ($record, $payment) {
            $record->refresh();
            if ($record->status === 'paid') return;
            $installment = $record->installment()->lockForUpdate()->firstOrFail();
            $enrolment = $installment->customerScheme()->lockForUpdate()->firstOrFail();
            abort_unless($enrolment->status === 'active' && $installment->status !== 'paid', 409, 'Installment is no longer payable.');
            $record->update([
                'status' => 'paid', 'transaction_id' => $payment['id'] ?? null,
                'receipt_number' => 'GP-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)), 'paid_at' => now(),
            ]);
            $installment->update(['status' => 'paid']);
        });
        return response()->json(['ok' => true]);
    }
}

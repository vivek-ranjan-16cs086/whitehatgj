<?php

namespace App\Console\Commands;

use App\Models\CustomerNotification;
use App\Models\CustomerScheme;
use App\Models\SchemeInstallment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class SendCustomerReminders extends Command
{
    protected $signature = 'gopinath:send-reminders';
    protected $description = 'Create account reminders for installments and customer occasions';

    public function handle(): int
    {
        $this->stopPlansWithTwoMissedWindows();
        SchemeInstallment::whereIn('status', ['due', 'upcoming'])->whereDate('due_date', '<', today())->update(['status' => 'overdue']);
        SchemeInstallment::where('status', 'upcoming')->whereDate('due_date', today())->update(['status' => 'due']);
        CustomerScheme::readyToComplete()->update(['status' => 'completed']);
        $created = 0;
        $target = today()->addDays(5);
        $installments = SchemeInstallment::with('customerScheme.user')->whereDate('due_date', $target)->where('status', '!=', 'paid')->get();
        foreach ($installments as $installment) {
            $customer = $installment->customerScheme->user;
            $notice = CustomerNotification::firstOrCreate(['dedupe_key' => 'installment-'.$installment->id.'-'.$target->toDateString()], ['user_id' => $customer->id, 'type' => 'installment_reminder', 'title' => 'Your monthly installment is coming up', 'message' => 'Your installment of ₹'.number_format((float) $installment->amount, 2).' is due on '.$installment->due_date->format('d M Y').'.']);
            $created += (int) $notice->wasRecentlyCreated;
            if ($notice->wasRecentlyCreated && $customer->email) {
                Mail::raw("Dear {$customer->name},\n\nYour monthly payment window opens on the 1st and closes on the 5th. Please sign in to pay your installment. Any missed installment is carried forward to the next payment.", function ($mail) use ($customer) {
                    $mail->to($customer->email)->subject('Upcoming Gopinath Alankar payment window');
                });
            }
        }

        foreach (User::where('role', 'customer')->whereNotNull('date_of_birth')->whereNotNull('email')->get() as $customer) {
            $this->createOccasion($customer, 'birthday', $customer->date_of_birth, $created);
            if ($customer->marital_status === 'married' && $customer->anniversary_date) $this->createOccasion($customer, 'anniversary', $customer->anniversary_date, $created);
        }

        foreach (CustomerScheme::with('user')->where('status', 'active')->whereDate('maturity_date', today()->addDays(30))->get() as $customerScheme) {
            $notice = CustomerNotification::firstOrCreate(['dedupe_key' => 'maturity-'.$customerScheme->id], ['user_id' => $customerScheme->user_id, 'type' => 'scheme_maturity', 'title' => 'Your savings plan is nearing maturity', 'message' => 'Your '.$customerScheme->scheme->name.' plan is due to mature on '.$customerScheme->maturity_date->format('d M Y').'. Please contact the store to confirm the benefit and redemption steps.']);
            $created += (int) $notice->wasRecentlyCreated;
        }

        $this->info("Created {$created} customer reminders.");
        return self::SUCCESS;
    }

    private function stopPlansWithTwoMissedWindows(): void
    {
        CustomerScheme::with('installments')->where('status', 'active')->get()->each(function (CustomerScheme $plan) {
            $missed = $plan->installments->filter(fn ($item) => $item->status !== 'paid' && $item->due_date->lt(today()))
                ->sortByDesc('installment_number')->take(2);
            if ($missed->count() === 2) {
                $plan->update(['status' => 'defaulted', 'defaulted_at' => now()]);
                CustomerNotification::firstOrCreate(
                    ['dedupe_key' => 'defaulted-'.$plan->id],
                    ['user_id' => $plan->user_id, 'type' => 'plan_defaulted', 'title' => 'Savings plan stopped', 'message' => 'Your plan has been stopped after two consecutive unpaid monthly windows. Please contact the store for assistance.']
                );
            }
        });
    }

    private function createOccasion(User $customer, string $type, Carbon $date, int &$created): void
    {
        $target = today()->addDays(7);
        $next = Carbon::createFromDate($target->year, $date->month, $date->day);
        if ($next->lt($target)) $next->addYear();
        if (! $next->isSameDay($target)) return;
        $notice = CustomerNotification::firstOrCreate(['dedupe_key' => $type.'-'.$customer->id.'-'.$target->year], ['user_id' => $customer->id, 'type' => $type.'_reminder', 'title' => 'A special occasion is coming up', 'message' => 'Your '.$type.' is coming up on '.$next->format('d M').'. Ask the store about any current offers.']);
        $created += (int) $notice->wasRecentlyCreated;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Policy;
use App\Models\User;
use App\Notifications\RenewalReminder;
use Illuminate\Console\Command;

class SendRenewalReminders extends Command
{
    protected $signature = 'agentpolicy:send-renewal-reminders';
    protected $description = 'Send in-app reminders to agency users for upcoming policy renewals';

    public function handle(): int
    {
        $sent = 0;
        $today = now()->startOfDay();

        foreach ([30, 7, 1] as $days) {
            $renewalDate = $today->copy()->addDays($days)->toDateString();

            Policy::query()
                ->with('customer')
                ->where('status', 'active')
                ->whereDate('renewal_date', $renewalDate)
                ->chunkById(100, function ($policies) use ($days, $renewalDate, &$sent) {
                    foreach ($policies as $policy) {
                        if (!$policy->customer) {
                            continue;
                        }

                        $dedupeKey = "{$policy->id}:{$renewalDate}:{$days}";
                        $users = User::query()
                            ->where('agency_id', $policy->agency_id)
                            ->get();

                        foreach ($users as $user) {
                            $alreadySent = $user->notifications()
                                ->where('type', RenewalReminder::class)
                                ->where('data->dedupe_key', $dedupeKey)
                                ->exists();

                            if ($alreadySent) {
                                continue;
                            }

                            $user->notify(new RenewalReminder(
                                policyId: $policy->id,
                                policyNumber: $policy->policy_number,
                                customerName: $policy->customer->name,
                                renewalDate: $renewalDate,
                                daysRemaining: $days,
                                dedupeKey: $dedupeKey,
                            ));
                            $sent++;
                        }
                    }
                });
        }

        $this->info("Created {$sent} in-app renewal reminder(s).");

        return self::SUCCESS;
    }
}

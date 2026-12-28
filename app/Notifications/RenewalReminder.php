<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RenewalReminder extends Notification
{
    use Queueable;

    public function __construct(
        public readonly int $policyId,
        public readonly string $policyNumber,
        public readonly string $customerName,
        public readonly string $renewalDate,
        public readonly int $daysRemaining,
        public readonly string $dedupeKey,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isTamil = ($notifiable->locale ?? 'en') === 'ta';

        $title = $isTamil ? 'பாலிசி புதுப்பிப்பு நினைவூட்டல்' : 'Policy renewal reminder';
        $body = $isTamil
            ? "{$this->customerName} அவர்களின் {$this->policyNumber} பாலிசி {$this->daysRemaining} நாட்களில் புதுப்பிக்கப்பட வேண்டும்."
            : " {$this->policyNumber} for {$this->customerName} is due for renewal in {$this->daysRemaining} day(s).";

        return [
            'title' => $title,
            'body' => trim($body),
            'policy_id' => $this->policyId,
            'policy_number' => $this->policyNumber,
            'renewal_date' => $this->renewalDate,
            'days_remaining' => $this->daysRemaining,
            'dedupe_key' => $this->dedupeKey,
            'url' => route('policies.index'),
        ];
    }
}

<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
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

    /**
     * Send email first so a mail transport failure does not leave a database
     * notification that would incorrectly suppress a retry on the next run.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isTamil = ($notifiable->locale ?? 'en') === 'ta';

        if ($isTamil) {
            return (new MailMessage)
                ->subject('பாலிசி புதுப்பிப்பு நினைவூட்டல்')
                ->greeting('வணக்கம் ' . $notifiable->name . ',')
                ->line($this->customerName . ' அவர்களின் ' . $this->policyNumber . ' பாலிசி ' . $this->daysRemaining . ' நாட்களில் புதுப்பிக்கப்பட வேண்டும்.')
                ->line('புதுப்பிப்பு தேதி: ' . $this->renewalDate)
                ->action('பாலிசிகளைப் பார்க்கவும்', route('policies.index'))
                ->line('AgentPolicy AI - தானாக அனுப்பப்பட்ட நினைவூட்டல்.');
        }

        return (new MailMessage)
            ->subject('Policy renewal reminder: ' . $this->policyNumber)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A policy managed by your agency is approaching renewal.')
            ->line('Customer: ' . $this->customerName)
            ->line('Policy: ' . $this->policyNumber)
            ->line('Renewal date: ' . $this->renewalDate)
            ->line('Days remaining: ' . $this->daysRemaining)
            ->action('View policies', route('policies.index'))
            ->line('This is an automated reminder from AgentPolicy AI.');
    }

    public function toDatabase(object $notifiable): array
    {
        $isTamil = ($notifiable->locale ?? 'en') === 'ta';

        $title = $isTamil ? 'பாலிசி புதுப்பிப்பு நினைவூட்டல்' : 'Policy renewal reminder';
        $body = $isTamil
            ? "{$this->customerName} அவர்களின் {$this->policyNumber} பாலிசி {$this->daysRemaining} நாட்களில் புதுப்பிக்கப்பட வேண்டும்."
            : "{$this->policyNumber} for {$this->customerName} is due for renewal in {$this->daysRemaining} day(s).";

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

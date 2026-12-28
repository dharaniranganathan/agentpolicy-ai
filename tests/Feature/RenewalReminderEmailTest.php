<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RenewalReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\TestCase;

class RenewalReminderEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_renewal_reminder_includes_email_and_database_channels(): void
    {
        $user = new User([
            'name' => 'Demo Agent',
            'email' => 'agent@example.test',
            'locale' => 'en',
        ]);

        $notification = new RenewalReminder(
            policyId: 10,
            policyNumber: 'DEMO-1001',
            customerName: 'Sample Customer',
            renewalDate: '2027-01-27',
            daysRemaining: 30,
            dedupeKey: '10:2027-01-27:30',
        );

        $this->assertSame(['mail', 'database'], $notification->via($user));

        $mail = $notification->toMail($user);
        $this->assertInstanceOf(MailMessage::class, $mail);
        $this->assertSame('Policy renewal reminder: DEMO-1001', $mail->subject);
    }

    public function test_tamil_agent_receives_tamil_email_subject(): void
    {
        $user = new User([
            'name' => 'Demo Agent',
            'email' => 'agent@example.test',
            'locale' => 'ta',
        ]);

        $notification = new RenewalReminder(
            policyId: 10,
            policyNumber: 'DEMO-1001',
            customerName: 'Sample Customer',
            renewalDate: '2027-01-27',
            daysRemaining: 7,
            dedupeKey: '10:2027-01-27:7',
        );

        $mail = $notification->toMail($user);

        $this->assertSame('பாலிசி புதுப்பிப்பு நினைவூட்டல்', $mail->subject);
    }
}

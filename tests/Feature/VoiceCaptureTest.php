<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoiceCaptureTest extends TestCase
{
    use RefreshDatabase;

    private function owner(string $suffix = 'voice'): array
    {
        $agency = Agency::create(['name' => 'Voice Agency ' . $suffix]);
        $user = User::create([
            'agency_id' => $agency->id,
            'name' => 'Voice Owner',
            'email' => $suffix . '@example.test',
            'password' => 'password-password',
            'role' => 'owner',
            'locale' => 'en',
            'is_active' => true,
        ]);

        return [$agency, $user];
    }

    public function test_confirmed_voice_note_creates_customer_activity_and_follow_up(): void
    {
        [$agency, $user] = $this->owner();
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Ravi']);

        $this->actingAs($user)->post(route('voice-notes.store'), [
            'customer_id' => $customer->id,
            'transcript' => 'Met Ravi today and discussed family health insurance.',
            'summary' => 'Health insurance discussion',
            'follow_up_title' => 'Call Ravi about health plan',
            'follow_up_due_at' => today()->addDays(3)->toDateString(),
        ])->assertRedirect(route('voice-notes.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('activities', [
            'agency_id' => $agency->id,
            'user_id' => $user->id,
            'event' => 'voice_note_logged',
            'subject_type' => Customer::class,
            'subject_id' => $customer->id,
        ]);
        $this->assertDatabaseHas('follow_ups', [
            'agency_id' => $agency->id,
            'customer_id' => $customer->id,
            'title' => 'Call Ravi about health plan',
        ]);

        $this->actingAs($user)->get(route('customers.show', $customer))
            ->assertOk()
            ->assertSee('Customer activity timeline')
            ->assertSee('Transcript: Met Ravi today and discussed family health insurance.');
    }

    public function test_voice_note_rejects_customer_from_another_agency(): void
    {
        [$agency, $user] = $this->owner('scope-a');
        [$otherAgency] = $this->owner('scope-b');
        $otherCustomer = Customer::create(['agency_id' => $otherAgency->id, 'name' => 'Other Agency Customer']);

        $this->actingAs($user)->post(route('voice-notes.store'), [
            'customer_id' => $otherCustomer->id,
            'transcript' => 'Discussed renewal options with customer.',
        ])->assertSessionHasErrors('customer_id');

        $this->assertDatabaseCount('activities', 0);
        $this->assertDatabaseCount('follow_ups', 0);
    }

    public function test_agent_can_only_create_voice_notes_for_assigned_customers(): void
    {
        [$agency, $owner] = $this->owner('agent-scope');
        $agent = User::create([
            'agency_id' => $agency->id,
            'name' => 'Assigned Agent',
            'email' => 'assigned-agent@example.test',
            'password' => 'password-password',
            'role' => 'agent',
            'locale' => 'en',
            'is_active' => true,
        ]);
        $assigned = Customer::create(['agency_id' => $agency->id, 'assigned_agent_id' => $agent->id, 'name' => 'Assigned Customer']);
        $unassigned = Customer::create(['agency_id' => $agency->id, 'name' => 'Unassigned Customer']);

        $this->actingAs($agent)->get(route('voice-notes.index'))->assertOk()->assertSee('Assigned Customer')->assertDontSee('Unassigned Customer');
        $this->actingAs($agent)->post(route('voice-notes.store'), [
            'customer_id' => $unassigned->id,
            'transcript' => 'Discussed renewal options with customer.',
        ])->assertSessionHasErrors('customer_id');

        $this->actingAs($agent)->post(route('voice-notes.store'), [
            'customer_id' => $assigned->id,
            'transcript' => 'Discussed renewal options with customer.',
        ])->assertRedirect(route('voice-notes.index'));
        $this->assertDatabaseHas('activities', ['agency_id' => $agency->id, 'subject_id' => $assigned->id, 'event' => 'voice_note_logged']);
    }
}

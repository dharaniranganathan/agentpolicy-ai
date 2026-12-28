<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\Insurer;
use App\Models\Policy;
use App\Models\PremiumPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumCollectionLedgerTest extends TestCase
{
    use RefreshDatabase;

    public function test_multiple_partial_collections_create_separate_receipts_and_update_balance(): void
    {
        [$agency, $user, $due] = $this->makeDueItem();

        $this->actingAs($user)->post(route('payments.mark-paid', $due), [
            'amount_received' => '250.00',
            'payment_method' => 'upi',
            'received_at' => now()->toDateString(),
            'external_reference' => 'UPI-001',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('payments.mark-paid', $due), [
            'amount_received' => '750.00',
            'payment_method' => 'bank_transfer',
            'received_at' => now()->toDateString(),
            'external_reference' => 'BANK-002',
        ])->assertRedirect();

        $this->assertDatabaseHas('premium_payments', [
            'id' => $due->id,
            'paid_amount' => '1000.00',
            'status' => 'paid',
        ]);
        $this->assertDatabaseCount('collection_transactions', 2);
        $this->assertDatabaseCount('financial_audit_events', 2);
        $this->assertSame(2, $due->fresh()->collectionTransactions()->count());
    }

    public function test_collection_cannot_exceed_outstanding_amount(): void
    {
        [, $user, $due] = $this->makeDueItem();

        $this->actingAs($user)->post(route('payments.mark-paid', $due), [
            'amount_received' => '1000.01',
            'payment_method' => 'cash',
            'received_at' => now()->toDateString(),
        ])->assertSessionHasErrors('amount_received');

        $this->assertDatabaseCount('collection_transactions', 0);
    }

    public function test_agent_cannot_record_collection_for_another_agency(): void
    {
        [$agency, $user] = $this->makeDueItem();
        $otherAgency = Agency::create(['name' => 'Other Agency']);
        $otherCustomer = Customer::create(['agency_id' => $otherAgency->id, 'name' => 'Other Customer']);
        $otherInsurer = Insurer::create(['agency_id' => $otherAgency->id, 'name' => 'Other Insurer']);
        $otherPolicy = Policy::create([
            'agency_id' => $otherAgency->id,
            'customer_id' => $otherCustomer->id,
            'insurer_id' => $otherInsurer->id,
            'policy_number' => 'OTHER-001',
            'premium_amount' => 1000,
            'renewal_date' => now()->addYear()->toDateString(),
        ]);
        $otherDue = PremiumPayment::create([
            'agency_id' => $otherAgency->id,
            'policy_id' => $otherPolicy->id,
            'amount_due' => 1000,
            'due_date' => now()->toDateString(),
        ]);

        $this->actingAs($user)->post(route('payments.mark-paid', $otherDue), [
            'amount_received' => '100',
            'payment_method' => 'cash',
            'received_at' => now()->toDateString(),
        ])->assertNotFound();

        $this->assertDatabaseCount('collection_transactions', 0);
    }

    private function makeDueItem(): array
    {
        $agency = Agency::create(['name' => 'Test Agency']);
        $user = User::create([
            'agency_id' => $agency->id,
            'name' => 'Test Agent',
            'email' => 'agent-' . uniqid() . '@example.test',
            'password' => 'password-password',
            'role' => 'owner',
        ]);
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Test Customer']);
        $insurer = Insurer::create(['agency_id' => $agency->id, 'name' => 'Test Insurer']);
        $policy = Policy::create([
            'agency_id' => $agency->id,
            'customer_id' => $customer->id,
            'insurer_id' => $insurer->id,
            'policy_number' => 'POL-' . uniqid(),
            'premium_amount' => 1000,
            'renewal_date' => now()->addYear()->toDateString(),
        ]);
        $due = PremiumPayment::create([
            'agency_id' => $agency->id,
            'policy_id' => $policy->id,
            'amount_due' => 1000,
            'due_date' => now()->toDateString(),
        ]);

        return [$agency, $user, $due];
    }
}

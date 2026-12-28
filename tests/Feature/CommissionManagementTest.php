<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\Customer;
use App\Models\Insurer;
use App\Models\Policy;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_commission_is_generated_using_matching_product_rule_and_can_be_received_in_parts(): void
    {
        [$agency, $user, $policy, $insurer, $product] = $this->makePolicy();

        CommissionRule::create([
            'agency_id' => $agency->id, 'name' => 'Insurer default', 'insurer_id' => $insurer->id,
            'rate_percent' => 5, 'is_active' => true,
        ]);
        CommissionRule::create([
            'agency_id' => $agency->id, 'name' => 'Product special', 'insurer_id' => $insurer->id,
            'product_id' => $product->id, 'rate_percent' => 12.5, 'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('commissions.generate'))->assertRedirect();

        $entry = CommissionEntry::where('policy_id', $policy->id)->firstOrFail();
        $this->assertSame('125.00', $entry->expected_amount);
        $this->assertSame('12.5000', $entry->rate_percent);

        $this->actingAs($user)->post(route('commissions.received', $entry), [
            'received_amount' => '50.00', 'received_at' => now()->toDateString(), 'reference' => 'INS-001',
        ])->assertRedirect();

        $this->assertDatabaseHas('commission_entries', [
            'id' => $entry->id, 'received_amount' => '50.00', 'status' => 'partial',
        ]);
    }

    public function test_commission_generation_is_idempotent_for_existing_policy_entries(): void
    {
        [$agency, $user, $policy, $insurer] = $this->makePolicy();
        CommissionRule::create([
            'agency_id' => $agency->id, 'name' => 'Insurer rate', 'insurer_id' => $insurer->id,
            'rate_percent' => 10, 'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('commissions.generate'))->assertRedirect();
        $this->actingAs($user)->post(route('commissions.generate'))->assertRedirect();

        $this->assertDatabaseCount('commission_entries', 1);
    }

    public function test_agent_cannot_reconcile_another_agencys_commission(): void
    {
        [$agency, $user, $policy, $insurer] = $this->makePolicy();
        $otherAgency = Agency::create(['name' => 'Other Agency']);
        $otherCustomer = Customer::create(['agency_id' => $otherAgency->id, 'name' => 'Other Customer']);
        $otherInsurer = Insurer::create(['agency_id' => $otherAgency->id, 'name' => 'Other Insurer']);
        $otherPolicy = Policy::create([
            'agency_id' => $otherAgency->id, 'customer_id' => $otherCustomer->id,
            'insurer_id' => $otherInsurer->id, 'policy_number' => 'OTHER-' . uniqid(),
            'premium_amount' => 1000, 'renewal_date' => now()->addYear()->toDateString(),
        ]);
        $entry = CommissionEntry::create([
            'agency_id' => $otherAgency->id, 'policy_id' => $otherPolicy->id,
            'premium_basis' => 1000, 'rate_percent' => 10, 'expected_amount' => 100,
            'received_amount' => 0, 'status' => 'pending',
        ]);

        $this->actingAs($user)->post(route('commissions.received', $entry), [
            'received_amount' => '50', 'received_at' => now()->toDateString(),
        ])->assertNotFound();
    }

    private function makePolicy(): array
    {
        $agency = Agency::create(['name' => 'Commission Test Agency']);
        $user = User::create([
            'agency_id' => $agency->id, 'name' => 'Agent', 'email' => uniqid() . '@example.test',
            'password' => 'password-password', 'role' => 'owner',
        ]);
        $customer = Customer::create(['agency_id' => $agency->id, 'name' => 'Customer']);
        $insurer = Insurer::create(['agency_id' => $agency->id, 'name' => 'Insurer']);
        $product = Product::create(['agency_id' => $agency->id, 'insurer_id' => $insurer->id, 'name' => 'Product']);
        $policy = Policy::create([
            'agency_id' => $agency->id, 'customer_id' => $customer->id, 'insurer_id' => $insurer->id,
            'product_id' => $product->id, 'policy_number' => 'POL-' . uniqid(),
            'premium_amount' => 1000, 'renewal_date' => now()->addYear()->toDateString(),
        ]);
        return [$agency, $user, $policy, $insurer, $product];
    }
}

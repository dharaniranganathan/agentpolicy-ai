<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\CashbookEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingCashbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_agency_can_record_income_and_expenses_with_audit_events(): void
    {
        $agency = Agency::create(['name' => 'Cashbook Agency']);
        $user = User::create([
            'agency_id' => $agency->id, 'name' => 'Owner', 'email' => uniqid() . '@example.test',
            'password' => 'password-password', 'role' => 'owner',
        ]);

        $this->actingAs($user)->post(route('accounting.store'), [
            'entry_type' => 'income', 'category' => 'Commission', 'description' => 'Insurer commission',
            'amount' => '2500.00', 'entry_date' => now()->toDateString(), 'payment_method' => 'bank_transfer',
            'reference' => 'COMM-01',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('accounting.store'), [
            'entry_type' => 'expense', 'category' => 'Travel', 'description' => 'Client visit',
            'amount' => '500.00', 'entry_date' => now()->toDateString(), 'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseCount('cashbook_entries', 2);
        $this->assertDatabaseCount('financial_audit_events', 2);
        $this->assertSame('2000.00', number_format(
            (float) CashbookEntry::where('agency_id', $agency->id)->where('entry_type', 'income')->sum('amount')
            - (float) CashbookEntry::where('agency_id', $agency->id)->where('entry_type', 'expense')->sum('amount'), 2, '.', ''
        ));
    }

    public function test_cashbook_rejects_invalid_entry_type_and_zero_amount(): void
    {
        $agency = Agency::create(['name' => 'Validation Agency']);
        $user = User::create([
            'agency_id' => $agency->id, 'name' => 'Owner', 'email' => uniqid() . '@example.test',
            'password' => 'password-password', 'role' => 'owner',
        ]);

        $this->actingAs($user)->post(route('accounting.store'), [
            'entry_type' => 'transfer', 'category' => 'Test', 'description' => 'Invalid',
            'amount' => '0', 'entry_date' => now()->toDateString(), 'payment_method' => 'cash',
        ])->assertSessionHasErrors(['entry_type', 'amount']);

        $this->assertDatabaseCount('cashbook_entries', 0);
    }
}

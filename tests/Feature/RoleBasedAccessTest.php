<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleBasedAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        $agency = Agency::create(['name' => 'Test Agency']);
        return User::create([
            'agency_id' => $agency->id, 'name' => ucfirst($role), 'email' => $role.'@example.test',
            'password' => Hash::make('password-password'), 'role' => $role, 'locale' => 'en', 'is_active' => true,
        ]);
    }

    public function test_accountant_can_view_accounting_but_agent_cannot(): void
    {
        $accountant = $this->user('accountant');
        $this->actingAs($accountant)->get(route('accounting.index'))->assertOk();
        $agent = $this->user('agent');
        $this->actingAs($agent)->get(route('accounting.index'))->assertForbidden();
    }

    public function test_viewer_cannot_open_customer_creation(): void
    {
        $this->actingAs($this->user('viewer'))->get(route('customers.create'))->assertForbidden();
    }

    public function test_inactive_user_is_denied_even_with_valid_session(): void
    {
        $agent = $this->user('agent');
        $agent->update(['is_active' => false]);
        $this->actingAs($agent)->get(route('dashboard'))->assertForbidden();
    }

    public function test_admin_cannot_assign_owner_role(): void
    {
        $admin = $this->user('admin');
        $target = User::create([
            'agency_id' => $admin->agency_id, 'name' => 'Agent', 'email' => 'target@example.test',
            'password' => Hash::make('password-password'), 'role' => 'agent', 'locale' => 'en', 'is_active' => true,
        ]);
        $this->actingAs($admin)->put(route('team.update', $target), [
            'role' => 'owner', 'is_active' => 1,
         ])->assertSessionHasErrors('role');
    }
}

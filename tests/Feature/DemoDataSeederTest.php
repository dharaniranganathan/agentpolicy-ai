<?php

namespace Tests\Feature;

use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_a_complete_synthetic_workspace(): void
    {
        $this->seed(DemoDataSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'demo@agentpolicy.test']);
        foreach (['owner', 'admin', 'accountant', 'viewer'] as $role) {
            $this->assertDatabaseHas('users', ['email' => 'demo-'.$role.'@agentpolicy.test', 'role' => $role]);
        }
        $this->assertSame(6, DB::table('customers')->count());
        $this->assertSame(3, DB::table('insurers')->count());
        $this->assertSame(3, DB::table('products')->count());
        $this->assertSame(6, DB::table('policies')->count());
        $this->assertSame(6, DB::table('premium_payments')->count());
        $this->assertSame(2, DB::table('collection_transactions')->count());
        $this->assertSame(6, DB::table('commission_entries')->count());
        $this->assertSame(4, DB::table('follow_ups')->count());
        $this->assertSame(4, DB::table('cashbook_entries')->count());
    }

    public function test_demo_seeder_is_safe_to_run_more_than_once(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(1, DB::table('agencies')->count());
        $this->assertSame(1, DB::table('users')->where('email', 'demo@agentpolicy.test')->count());
        $this->assertSame(5, DB::table('users')->count());
        $this->assertSame(6, DB::table('customers')->count());
        $this->assertSame(6, DB::table('policies')->count());
        $this->assertSame(2, DB::table('collection_transactions')->count());
        $this->assertSame(6, DB::table('commission_entries')->count());
        $this->assertSame(4, DB::table('cashbook_entries')->count());
    }
}

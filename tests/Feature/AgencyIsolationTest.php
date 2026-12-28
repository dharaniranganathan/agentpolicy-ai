<?php

namespace Tests\\Feature;

use App\\Models\\Agency;
use App\\Models\\Customer;
use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class AgencyIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_only_list_customers_in_their_own_agency(): void
    {
        $agencyA = Agency::create(['name'=>'Agency A']);
        $agencyB = Agency::create(['name'=>'Agency B']);
        $user = User::create(['agency_id'=>$agencyA->id,'name'=>'Agent A','email'=>'a@example.test','password'=>'password-password','role'=>'owner']);
        Customer::create(['agency_id'=>$agencyA->id,'name'=>'Visible Customer']);
        Customer::create(['agency_id'=>$agencyB->id,'name'=>'Private Customer']);

        $response = $this->actingAs($user)->get(route('customers.index'));

        $response->assertOk();
        $response->assertSee('Visible Customer');
        $response->assertDontSee('Private Customer');
    }

    public function test_agent_cannot_edit_another_agencys_customer(): void
    {
        $agencyA = Agency::create(['name'=>'Agency A']);
        $agencyB = Agency::create(['name'=>'Agency B']);
        $user = User::create(['agency_id'=>$agencyA->id,'name'=>'Agent A','email'=>'a@example.test','password'=>'password-password','role'=>'owner']);
        $foreignCustomer = Customer::create(['agency_id'=>$agencyB->id,'name'=>'Private Customer']);

        $this->actingAs($user)->get(route('customers.edit',$foreignCustomer))->assertNotFound();
    }
}
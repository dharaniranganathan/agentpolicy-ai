<?php
namespace Tests\Feature;
use App\Models\Agency;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class CompleteBusinessSuiteTest extends TestCase {
 use RefreshDatabase;
 private function owner(string $tag): array {$a=Agency::create(['name'=>'Suite '.$tag]);$u=User::create(['agency_id'=>$a->id,'name'=>'Owner','email'=>'owner'.$tag.'@example.test','password'=>'password-password','role'=>'owner','locale'=>'en','is_active'=>true]);return [$a,$u];}
 public function test_claims_are_agency_scoped_and_status_can_be_updated(): void {
  [$a,$u]=$this->owner('claims');$c=Customer::create(['agency_id'=>$a->id,'name'=>'Claim Customer']);
  $this->actingAs($u)->post(route('claims.store'),['customer_id'=>$c->id,'claim_number'=>'CLM-100','incident_date'=>today()->subDay()->toDateString(),'claim_type'=>'health','status'=>'submitted','claim_amount'=>12000])->assertRedirect();
  $claim=DB::table('claim_cases')->where('agency_id',$a->id)->first();$this->assertNotNull($claim);
  $this->actingAs($u)->put(route('claims.update',$claim->id),['status'=>'under_review'])->assertRedirect();
  $this->assertSame('under_review',DB::table('claim_cases')->where('id',$claim->id)->value('status'));
 }
 public function test_lead_conversion_creates_customer_in_same_agency(): void {
  [$a,$u]=$this->owner('leads');
  $this->actingAs($u)->post(route('leads.store'),['name'=>'Prospect','phone'=>'9876543210','stage'=>'qualified'])->assertRedirect();
  $lead=DB::table('sales_leads')->where('agency_id',$a->id)->first();
  $this->actingAs($u)->post(route('leads.convert',$lead->id))->assertRedirect();
  $this->assertDatabaseHas('customers',['id'=>$lead->customer_id ?? DB::table('sales_leads')->where('id',$lead->id)->value('customer_id'),'agency_id'=>$a->id]);
 }
 public function test_portal_requires_login_and_can_submit_customer_service_request(): void {
  [$a,$u]=$this->owner('portal');$c=Customer::create(['agency_id'=>$a->id,'name'=>'Portal Customer']);
  DB::table('customer_portal_accounts')->insert(['customer_id'=>$c->id,'email'=>'portal@example.test','password'=>bcrypt('customer-password'),'is_active'=>true,'created_at'=>now(),'updated_at'=>now()]);
  $this->get(route('portal.home'))->assertRedirect(route('portal.login'));
  $this->post(route('portal.login.store'),['email'=>'portal@example.test','password'=>'customer-password'])->assertRedirect(route('portal.home'));
  $this->get(route('portal.home'))->assertOk()->assertSee('Portal Customer');
  $this->post(route('portal.requests.store'),['request_type'=>'renewal','subject'=>'Renewal support','description'=>'Please contact me.'])->assertRedirect();
  $this->assertDatabaseHas('customer_service_requests',['customer_id'=>$c->id,'agency_id'=>$a->id]);
  $this->post(route('portal.password.change'),['current_password'=>'customer-password','password'=>'new-customer-password','password_confirmation'=>'new-customer-password'])->assertRedirect();
  $this->assertTrue(Hash::check('new-customer-password',DB::table('customer_portal_accounts')->where('customer_id',$c->id)->value('password')));
 }
 public function test_agent_cannot_view_another_agents_claims(): void {
  [$a,$owner]=$this->owner('scope');$agentA=User::create(['agency_id'=>$a->id,'name'=>'Agent A','email'=>'agentA@example.test','password'=>'password-password','role'=>'agent','locale'=>'en','is_active'=>true]);$agentB=User::create(['agency_id'=>$a->id,'name'=>'Agent B','email'=>'agentB@example.test','password'=>'password-password','role'=>'agent','locale'=>'en','is_active'=>true]);$c=Customer::create(['agency_id'=>$a->id,'assigned_agent_id'=>$agentB->id,'name'=>'B Customer']);
  DB::table('claim_cases')->insert(['agency_id'=>$a->id,'customer_id'=>$c->id,'assigned_agent_id'=>$agentB->id,'claim_number'=>'CLM-B','incident_date'=>today()->toDateString(),'claim_type'=>'health','status'=>'submitted','created_at'=>now(),'updated_at'=>now()]);
  $this->actingAs($agentA)->get(route('claims.index'))->assertOk()->assertDontSee('CLM-B');
 }
}
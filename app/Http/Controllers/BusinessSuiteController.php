<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class BusinessSuiteController extends Controller {
 private function agency(Request $r): int {return (int)$r->user()->agency_id;}
 private function agentScope(Request $r,$q,string $column='assigned_agent_id') {if($r->user()->role==='agent') $q->where($column,$r->user()->id);return $q;}
 public function claims(Request $r) {
  $q=DB::table('claim_cases as c')->join('customers as u','u.id','=','c.customer_id')->leftJoin('policies as p','p.id','=','c.policy_id')->where('c.agency_id',$this->agency($r));
  if($r->user()->role==='agent') $q->where('c.assigned_agent_id',$r->user()->id);
  $claims=$q->select('c.*','u.name as customer_name','p.policy_number')->orderByDesc('c.created_at')->paginate(20);
  $customers=$this->agentScope($r,DB::table('customers')->where('agency_id',$this->agency($r)))->orderBy('name')->get();
  $policies=$this->agentScope($r,DB::table('policies')->where('agency_id',$this->agency($r)))->get();
  return view('suite.claims',compact('claims','customers','policies'));
 }
 public function claimStore(Request $r) {
  $d=$r->validate(['customer_id'=>['required','integer',Rule::exists('customers','id')->where('agency_id',$this->agency($r))],'policy_id'=>['nullable','integer',Rule::exists('policies','id')->where('agency_id',$this->agency($r))],'claim_number'=>'required|string|max:100','incident_date'=>'required|date|before_or_equal:today','claim_amount'=>'nullable|numeric|min:0','claim_type'=>['required',Rule::in(['health','motor','life','property','travel','other'])],'status'=>['required',Rule::in(['submitted','documents_pending','under_review','approved','rejected','settled'])],'notes'=>'nullable|string|max:5000']);
  $customer=DB::table('customers')->where('agency_id',$this->agency($r))->where('id',$d['customer_id'])->first();abort_unless($customer,404);
  if($r->user()->role==='agent') abort_unless((int)$customer->assigned_agent_id===(int)$r->user()->id,404);
  if(!empty($d['policy_id'])) abort_unless(DB::table('policies')->where('id',$d['policy_id'])->where('customer_id',$d['customer_id'])->where('agency_id',$this->agency($r))->exists(),422);
  DB::table('claim_cases')->insert($d+['agency_id'=>$this->agency($r),'assigned_agent_id'=>$customer->assigned_agent_id,'created_at'=>now(),'updated_at'=>now()]);
  return back()->with('success','Claim case registered.');
 }
 public function claimUpdate(Request $r,int $id) {
  $q=DB::table('claim_cases')->where('id',$id)->where('agency_id',$this->agency($r));if($r->user()->role==='agent')$q->where('assigned_agent_id',$r->user()->id);abort_unless($q->exists(),404);
  $d=$r->validate(['status'=>['required',Rule::in(['submitted','documents_pending','under_review','approved','rejected','settled'])],'insurer_reference'=>'nullable|string|max:120','notes'=>'nullable|string|max:5000','resolved_at'=>'nullable|date']);
  $q->update($d+['updated_at'=>now()]);return back()->with('success','Claim updated.');
 }
 public function leads(Request $r) {
  $q=$this->agentScope($r,DB::table('sales_leads')->where('agency_id',$this->agency($r)));
  $leads=$q->orderByRaw("CASE stage WHEN 'new' THEN 1 WHEN 'contacted' THEN 2 WHEN 'qualified' THEN 3 WHEN 'proposal' THEN 4 WHEN 'won' THEN 5 ELSE 6 END")->orderByDesc('created_at')->paginate(25);
  $agents=DB::table('users')->where('agency_id',$this->agency($r))->where('role','agent')->where('is_active',true)->get();
  return view('suite.leads',compact('leads','agents'));
 }
 public function leadStore(Request $r) {
  $d=$r->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:190','source'=>'nullable|string|max:80','product_interest'=>'nullable|string|max:120','expected_premium'=>'nullable|numeric|min:0','stage'=>['required',Rule::in(['new','contacted','qualified','proposal','lost'])],'next_follow_up_at'=>'nullable|date','notes'=>'nullable|string|max:3000','assigned_agent_id'=>['nullable','integer',Rule::exists('users','id')->where('agency_id',$this->agency($r))->where('role','agent')->where('is_active',true)]]);
  if($r->user()->role==='agent')$d['assigned_agent_id']=$r->user()->id;
  DB::table('sales_leads')->insert($d+['agency_id'=>$this->agency($r),'created_at'=>now(),'updated_at'=>now()]);
  return back()->with('success','Lead added.');
 }
 public function leadUpdate(Request $r,int $id) {
  $q=DB::table('sales_leads')->where('id',$id)->where('agency_id',$this->agency($r));if($r->user()->role==='agent')$q->where('assigned_agent_id',$r->user()->id);abort_unless($q->exists(),404);
  $d=$r->validate(['stage'=>['required',Rule::in(['new','contacted','qualified','proposal','lost'])],'next_follow_up_at'=>'nullable|date','notes'=>'nullable|string|max:3000','expected_premium'=>'nullable|numeric|min:0']);$q->update($d+['updated_at'=>now()]);return back()->with('success','Lead updated.');
 }
 public function leadConvert(Request $r,int $id) {
  $lead=DB::table('sales_leads')->where('id',$id)->where('agency_id',$this->agency($r))->first();abort_unless($lead,404);if($r->user()->role==='agent')abort_unless((int)$lead->assigned_agent_id===(int)$r->user()->id,404);abort_if($lead->customer_id||$lead->stage==='lost',422);
  $customerId=DB::table('customers')->insertGetId(['agency_id'=>$this->agency($r),'assigned_agent_id'=>$lead->assigned_agent_id,'name'=>$lead->name,'phone'=>$lead->phone,'email'=>$lead->email,'notes'=>'Created from lead #'.$lead->id.'. '.$lead->notes,'created_at'=>now(),'updated_at'=>now()]);
  DB::table('sales_leads')->where('id',$id)->update(['customer_id'=>$customerId,'stage'=>'won','updated_at'=>now()]);
  return redirect()->route('customers.show',$customerId)->with('success','Lead converted to customer. Add the policy after proposal acceptance.');
 }
 public function messages(Request $r) {
  $q=DB::table('outbound_messages')->where('agency_id',$this->agency($r));if($r->user()->role==='agent')$q->where('sent_by',$r->user()->id);
  $messages=$q->orderByDesc('created_at')->paginate(20);
  $customers=$this->agentScope($r,DB::table('customers')->where('agency_id',$this->agency($r)))->orderBy('name')->get();
  return view('suite.messages',compact('messages','customers'));
 }
 public function messageStore(Request $r) {
  $d=$r->validate(['customer_id'=>['required','integer',Rule::exists('customers','id')->where('agency_id',$this->agency($r))],'channel'=>['required',Rule::in(['whatsapp','sms'])],'purpose'=>['required',Rule::in(['renewal','payment','claim','custom'])],'recipient'=>'required|string|max:190','body'=>'required|string|max:1500','consent_confirmed'=>'accepted']);
  $customer=DB::table('customers')->where('id',$d['customer_id'])->where('agency_id',$this->agency($r))->first();abort_unless($customer,404);if($r->user()->role==='agent')abort_unless((int)$customer->assigned_agent_id===(int)$r->user()->id,404);
  $id=DB::table('outbound_messages')->insertGetId(['agency_id'=>$this->agency($r),'customer_id'=>$customer->id,'sent_by'=>$r->user()->id,'channel'=>$d['channel'],'purpose'=>$d['purpose'],'recipient'=>$d['recipient'],'body'=>$d['body'],'status'=>'queued','created_at'=>now(),'updated_at'=>now()]);
  try {
   if($d['channel']==='whatsapp') {
    $token=config('agentpolicy.whatsapp_token');$phone=config('agentpolicy.whatsapp_phone_number_id');abort_if(!$token||!$phone,503,'WhatsApp provider not configured.');
    $res=Http::withToken($token)->post('https://graph.facebook.com/'.config('agentpolicy.whatsapp_api_version').'/'.$phone.'/messages',['messaging_product'=>'whatsapp','to'=>preg_replace('/\D+/','',$d['recipient']),'type'=>'text','text'=>['body'=>$d['body']]])->throw()->json();$providerId=data_get($res,'messages.0.id');
   } else {
    $sid=config('agentpolicy.twilio_sid');$token=config('agentpolicy.twilio_token');$from=config('agentpolicy.twilio_from');abort_if(!$sid||!$token||!$from,503,'SMS provider not configured.');
    $res=Http::asForm()->withBasicAuth($sid,$token)->post('https://api.twilio.com/2010-04-01/Accounts/'.$sid.'/Messages.json',['From'=>$from,'To'=>$d['recipient'],'Body'=>$d['body']])->throw()->json();$providerId=data_get($res,'sid');
   }
   DB::table('outbound_messages')->where('id',$id)->update(['status'=>'sent','provider_message_id'=>$providerId,'sent_at'=>now(),'updated_at'=>now()]);
  } catch(\Throwable $e) {DB::table('outbound_messages')->where('id',$id)->update(['status'=>'failed','error_message'=>'Provider send failed; check server logs and provider configuration.','updated_at'=>now()]);return back()->withErrors(['provider'=>'Message not sent. Check provider configuration and message history.']);}
  return back()->with('success','Message sent by the configured provider.');
 }
 public function payouts(Request $r) {
  $agency=$this->agency($r);
  $entries=DB::table('commission_entries as ce')->join('policies as p','p.id','=','ce.policy_id')->join('customers as c','c.id','=','p.customer_id')->where('ce.agency_id',$agency)->select('ce.*','p.policy_number','c.name as customer_name')->get();
  $payouts=DB::table('commission_payouts as cp')->leftJoin('users as u','u.id','=','cp.agent_id')->leftJoin('commission_entries as ce','ce.id','=','cp.commission_entry_id')->leftJoin('policies as p','p.id','=','ce.policy_id')->leftJoin('customers as c','c.id','=','p.customer_id')->where('cp.agency_id',$agency)->select('cp.*','u.name as agent_name','p.policy_number','c.name as customer_name')->orderByDesc('cp.paid_on')->paginate(20);
  return view('suite.payouts',compact('entries','payouts'));
 }
 public function payoutStore(Request $r) {
  $agency=$this->agency($r);$d=$r->validate(['commission_entry_id'=>['required','integer',Rule::exists('commission_entries','id')->where('agency_id',$agency)],'amount'=>'required|numeric|min:.01','paid_on'=>'required|date','payment_method'=>['required',Rule::in(['cash','upi','bank_transfer','card','cheque','other'])],'reference'=>'nullable|string|max:120','notes'=>'nullable|string|max:1000']);
  DB::transaction(function()use($r,$d,$agency){$e=DB::table('commission_entries')->where('agency_id',$agency)->where('id',$d['commission_entry_id'])->lockForUpdate()->first();abort_unless($e,404);$paid=DB::table('commission_payouts')->where('commission_entry_id',$e->id)->sum('amount');abort_if((float)$paid+(float)$d['amount']>(float)$e->received_amount+.001,422,'Payout exceeds commission actually received from the insurer.');$policy=DB::table('policies')->where('id',$e->policy_id)->first();DB::table('commission_payouts')->insert($d+['agency_id'=>$agency,'agent_id'=>$policy?->assigned_agent_id,'recorded_by'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);});
  return back()->with('success','Agent payout recorded.');
 }
 public function insights(Request $r) {
  $a=$this->agency($r);$monthly=collect(range(5,0))->map(function($n)use($a){$d=now()->startOfMonth()->subMonths($n);return ['label'=>$d->format('M Y'),'amount'=>(float)DB::table('collection_transactions')->where('agency_id',$a)->where('status','posted')->whereBetween('received_at',[$d->copy()->startOfMonth(),$d->copy()->endOfMonth()])->sum('amount')];});
  $avg=(float)$monthly->slice(3)->avg('amount');$stats=[
   'customers'=>DB::table('customers')->where('agency_id',$a)->count(),
   'policies'=>DB::table('policies')->where('agency_id',$a)->where('status','active')->count(),
   'renewals'=>DB::table('policies')->where('agency_id',$a)->whereBetween('renewal_date',[today(),today()->addDays(30)])->count(),
   'claims'=>DB::table('claim_cases')->where('agency_id',$a)->whereNotIn('status',['settled','rejected'])->count(),
   'leads'=>DB::table('sales_leads')->where('agency_id',$a)->whereNotIn('stage',['won','lost'])->count(),
   'followups'=>DB::table('follow_ups')->where('agency_id',$a)->whereNull('completed_at')->where('due_at','<',now())->count(),
   'commission'=>DB::table('commission_entries')->where('agency_id',$a)->sum(DB::raw('expected_amount-received_amount')),
   'income'=>DB::table('cashbook_entries')->where('agency_id',$a)->where('entry_type','income')->sum('amount'),
   'expenses'=>DB::table('cashbook_entries')->where('agency_id',$a)->where('entry_type','expense')->sum('amount'),\n   'agent_payouts'=>DB::table('commission_payouts')->where('agency_id',$a)->sum('amount'),
  ];
  return view('suite.insights',compact('monthly','avg','stats'));
 }
 public function portalAccount(Request $r,int $customer) {
  $c=DB::table('customers')->where('id',$customer)->where('agency_id',$this->agency($r))->first();abort_unless($c,404);
  $d=$r->validate(['email'=>'required|email|max:190','password'=>'required|string|min:12|confirmed']);
  abort_if(DB::table('customer_portal_accounts')->where('email',$d['email'])->where('customer_id','!=',$customer)->exists(),422,'That portal email is already used by another customer.');
  DB::table('customer_portal_accounts')->updateOrInsert(['customer_id'=>$customer],['email'=>$d['email'],'password'=>Hash::make($d['password']),'is_active'=>true,'updated_at'=>now(),'created_at'=>now()]);
  return back()->with('success','Customer portal account created/updated. Share credentials securely outside the app.');
 }
}
<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\InsuranceAssistantService;
class CustomerOperationsController extends Controller {
 private function agency(Request $r): int { return (int)$r->user()->agency_id; }
 public function serviceRequests(Request $r) {
  $q=DB::table('customer_service_requests as sr')->join('customers as c','c.id','=','sr.customer_id')->where('sr.agency_id',$this->agency($r));
  if($r->user()->role==='agent') $q->where('c.assigned_agent_id',$r->user()->id);
  $requests=$q->select('sr.*','c.name as customer_name')->orderByDesc('sr.created_at')->paginate(25);
  return view('suite.requests',compact('requests'));
 }
 public function updateServiceRequest(Request $r,int $id) {
  $q=DB::table('customer_service_requests as sr')->join('customers as c','c.id','=','sr.customer_id')->where('sr.id',$id)->where('sr.agency_id',$this->agency($r));
  if($r->user()->role==='agent') $q->where('c.assigned_agent_id',$r->user()->id);
  abort_unless($q->exists(),404);
  $d=$r->validate(['status'=>['required',Rule::in(['open','in_progress','resolved','closed'])],'resolution_notes'=>'nullable|string|max:3000']);
  DB::table('customer_service_requests')->where('id',$id)->update($d+['updated_at'=>now()]);
  return back()->with('success','Customer service request updated.');
 }
 public function aiSummary(Request $r,InsuranceAssistantService $assistant) {
  $r->validate(['ai_consent'=>'accepted']);
  try {
   $answer=$assistant->answer($this->agency($r),'Review the agency business performance using the supplied aggregate figures. Highlight operational priorities, risks and next actions. Do not invent data.',$r->user()->locale ?? 'en');
   return redirect()->route('insights.index')->with('ai_insight',$answer);
  } catch(\Throwable $e) { report($e); return back()->withErrors(['ai_insight'=>'AI insights are unavailable. Check that AI is enabled and configured.']); }
 }
}
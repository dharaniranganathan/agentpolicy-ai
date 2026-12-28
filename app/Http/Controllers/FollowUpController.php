<?php

namespace App\\Http\\Controllers;

use App\\Models\\Customer;
use App\\Models\\FollowUp;
use App\\Models\\Policy;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class FollowUpController extends Controller
{
    public function index(Request $r) { return view('followups.index',['followUps'=>FollowUp::where('agency_id',$r->user()->agency_id)->with(['customer','policy'])->orderByRaw('completed_at is not null')->orderBy('due_at')->paginate(15)]); }
    public function create(Request $r) { return view('followups.form',$this->formData($r,new FollowUp)); }
    public function store(Request $r) { $d=$this->validated($r); $d['agency_id']=$r->user()->agency_id; FollowUp::create($d); return redirect()->route('followups.index')->with('success','Follow-up created.'); }
    public function edit(Request $r, FollowUp $followup) { $this->own($r,$followup); return view('followups.form',$this->formData($r,$followup)); }
    public function update(Request $r, FollowUp $followup) { $this->own($r,$followup); $followup->update($this->validated($r)); return redirect()->route('followups.index')->with('success','Follow-up updated.'); }
    public function destroy(Request $r, FollowUp $followup) { $this->own($r,$followup); $followup->delete(); return back()->with('success','Follow-up deleted.'); }
    public function complete(Request $r, FollowUp $followup) { $this->own($r,$followup); $followup->update(['completed_at'=>$followup->completed_at ? null : now()]); return back()->with('success','Follow-up status updated.'); }
    private function formData(Request $r, FollowUp $f): array { $id=$r->user()->agency_id; return ['followUp'=>$f,'customers'=>Customer::where('agency_id',$id)->orderBy('name')->get(),'policies'=>Policy::where('agency_id',$id)->orderBy('policy_number')->get()]; }
    private function own(Request $r, FollowUp $f): void { abort_unless($f->agency_id===$r->user()->agency_id,404); }
    private function validated(Request $r): array { $id=$r->user()->agency_id; return $r->validate(['customer_id'=>['nullable','integer',Rule::exists('customers','id')->where('agency_id',$id)],'policy_id'=>['nullable','integer',Rule::exists('policies','id')->where('agency_id',$id)],'title'=>'required|string|max:180','description'=>'nullable|string|max:3000','due_at'=>'required|date']); }
}
<?php

namespace App\\Http\\Controllers;

use App\\Models\\Insurer;
use Illuminate\\Http\\Request;

class InsurerController extends Controller
{
    public function index(Request $r) { return view('insurers.index',['insurers'=>Insurer::where('agency_id',$r->user()->agency_id)->withCount('products')->orderBy('name')->paginate(15)]); }
    public function create() { return view('insurers.form',['insurer'=>new Insurer]); }
    public function store(Request $r) { $d=$this->validated($r); $d['agency_id']=$r->user()->agency_id; Insurer::create($d); return redirect()->route('insurers.index')->with('success','Insurer created.'); }
    public function edit(Request $r, Insurer $insurer) { $this->own($r,$insurer); return view('insurers.form',compact('insurer')); }
    public function update(Request $r, Insurer $insurer) { $this->own($r,$insurer); $insurer->update($this->validated($r)); return redirect()->route('insurers.index')->with('success','Insurer updated.'); }
    public function destroy(Request $r, Insurer $insurer) { $this->own($r,$insurer); abort_if($insurer->products()->exists() || $insurer->agency_id !== $r->user()->agency_id || \\App\\Models\\Policy::where('agency_id',$r->user()->agency_id)->where('insurer_id',$insurer->id)->exists(),422,'Remove linked products and policies before deleting this insurer.'); $insurer->delete(); return back()->with('success','Insurer deleted.'); }
    private function own(Request $r, Insurer $i): void { abort_unless($i->agency_id===$r->user()->agency_id,404); }
    private function validated(Request $r): array { return $r->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:190','website'=>'nullable|url|max:255']); }
}
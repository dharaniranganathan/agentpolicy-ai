<?php

namespace App\\Http\\Controllers;

use App\\Models\\Customer;
use Illuminate\\Http\\Request;

class CustomerController extends Controller
{
    public function index(Request $r) {
        $q = Customer::where('agency_id',$r->user()->agency_id);
        if ($term = $r->string('q')->toString()) $q->where(fn($x) => $x->where('name','like',"%$term%")->orWhere('phone','like',"%$term%"));
        return view('customers.index',['customers'=>$q->latest()->paginate(15)->withQueryString()]);
    }
    public function create() { return view('customers.form',['customer'=>new Customer]); }
    public function store(Request $r) {
        $data=$this->validated($r); $data['agency_id']=$r->user()->agency_id;
        Customer::create($data); return redirect()->route('customers.index')->with('success','Customer created.');
    }
    public function edit(Request $r, Customer $customer) { $this->own($r,$customer); return view('customers.form',compact('customer')); }
    public function update(Request $r, Customer $customer) { $this->own($r,$customer); $customer->update($this->validated($r)); return redirect()->route('customers.index')->with('success','Customer updated.'); }
    public function destroy(Request $r, Customer $customer) { $this->own($r,$customer); abort_if($customer->policies()->exists(),422,'Move or remove this customer’s policies before deleting the customer.'); $customer->delete(); return back()->with('success','Customer deleted.'); }
    private function own(Request $r, Customer $c): void { abort_unless($c->agency_id === $r->user()->agency_id,404); }
    private function validated(Request $r): array { return $r->validate(['name'=>'required|string|max:150','phone'=>'nullable|string|max:30','email'=>'nullable|email|max:190','date_of_birth'=>'nullable|date','address'=>'nullable|string|max:2000','notes'=>'nullable|string|max:5000']); }
}
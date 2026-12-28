<?php

namespace App\\Http\\Controllers;

use App\\Models\\Policy;
use App\\Models\\PremiumPayment;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class PaymentController extends Controller
{
    public function index(Request $r) {
        $payments=PremiumPayment::where('agency_id',$r->user()->agency_id)->with(['policy.customer'])->orderBy('due_date')->paginate(20);
        $policies=Policy::where('agency_id',$r->user()->agency_id)->orderBy('policy_number')->get();
        return view('payments.index',compact('payments','policies'));
    }
    public function store(Request $r) {
        $id=$r->user()->agency_id;
        $d=$r->validate([
            'policy_id'=>['required','integer',Rule::exists('policies','id')->where('agency_id',$id)],
            'amount_due'=>'required|numeric|min:0.01|max:9999999999',
            'due_date'=>'required|date',
            'notes'=>'nullable|string|max:2000',
        ]);
        $d['agency_id']=$id;
        PremiumPayment::create($d);
        return back()->with('success','Premium due item created.');
    }
    public function markPaid(Request $r, PremiumPayment $payment) {
        abort_unless($payment->agency_id===$r->user()->agency_id,404);
        $d=$r->validate(['paid_amount'=>['required','numeric','min:0','max:'.$payment->amount_due],'reference'=>'nullable|string|max:120']);
        $payment->update(['paid_amount'=>$d['paid_amount'],'reference'=>$d['reference']??null,'paid_at'=>now(),'status'=>((float)$d['paid_amount'] >= (float)$payment->amount_due ? 'paid' : 'partial')]);
        return back()->with('success','Payment marked as received.');
    }
}
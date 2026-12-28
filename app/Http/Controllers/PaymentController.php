<?php

namespace App\\Http\\Controllers;

use App\\Models\\Policy;
use App\\Models\\PremiumPayment;
use App\\Services\\RecordPremiumCollection;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $payments = PremiumPayment::where('agency_id', $r->user()->agency_id)
            ->with(['policy.customer', 'collectionTransactions.recorder']);
        $policies = Policy::where('agency_id', $r->user()->agency_id)->with('customer');
        if ($r->user()->role === 'agent') {
            $payments->whereHas('policy', fn ($q) => $q->where('assigned_agent_id', $r->user()->id));
            $policies->where('assigned_agent_id', $r->user()->id);
        }
        $payments = $payments->orderBy('due_date')->paginate(20);
        $policies = $policies->orderBy('policy_number')->get();

        return view('payments.index', compact('payments', 'policies'));
    }

    public function store(Request $r)
    {
        $id = $r->user()->agency_id;
        $policyRule = Rule::exists('policies', 'id')->where('agency_id', $id);
        if ($r->user()->role === 'agent') {
            $policyRule->where('assigned_agent_id', $r->user()->id);
        }
        $data = $r->validate([
            'policy_id' => ['required', 'integer', $policyRule],
            'amount_due' => 'required|numeric|min:0.01|max:9999999999',
            'due_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
        ]);
        $data['agency_id'] = $id;
        PremiumPayment::create($data);

        return back()->with('success', 'Premium due item created.');
    }

    public function markPaid(Request $r, PremiumPayment $payment, RecordPremiumCollection $recorder)
    {
        abort_unless($payment->agency_id === $r->user()->agency_id, 404);
        if ($r->user()->role === 'agent') {
            abort_unless($payment->policy()->where('assigned_agent_id', $r->user()->id)->exists(), 404);
        }

        $data = $r->validate([
            'amount_received' => 'required|numeric|min:0.01|max:9999999999',
            'payment_method' => ['required', Rule::in(['cash', 'upi', 'bank_transfer', 'card', 'cheque', 'other'])],
            'received_at' => 'required|date',
            'external_reference' => 'nullable|string|max:120',
        ]);

        $recorder->handle($r->user(), $payment->id, [
            'amount' => $data['amount_received'],
            'payment_method' => $data['payment_method'],
            'received_at' => $data['received_at'],
            'external_reference' => $data['external_reference'] ?? null,
        ]);

        return back()->with('success', 'Collection recorded and receipt generated.');
    }
}

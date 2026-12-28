<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FollowUpController extends Controller
{
    public function index(Request $r)
    {
        $query = FollowUp::where('agency_id', $r->user()->agency_id)->with(['customer', 'policy']);
        if ($r->user()->role === 'agent') {
            $query->where(function ($q) use ($r) {
                $q->where(function ($both) use ($r) {
                    $both->whereNotNull('customer_id')->whereNotNull('policy_id')
                        ->whereHas('customer', fn ($c) => $c->where('assigned_agent_id', $r->user()->id))
                        ->whereHas('policy', fn ($p) => $p->where('assigned_agent_id', $r->user()->id));
                })->orWhere(function ($customerOnly) use ($r) {
                    $customerOnly->whereNotNull('customer_id')->whereNull('policy_id')
                        ->whereHas('customer', fn ($c) => $c->where('assigned_agent_id', $r->user()->id));
                })->orWhere(function ($policyOnly) use ($r) {
                    $policyOnly->whereNull('customer_id')->whereNotNull('policy_id')
                        ->whereHas('policy', fn ($p) => $p->where('assigned_agent_id', $r->user()->id));
                });
            });
        }
        return view('followups.index', ['followUps' => $query->orderByRaw('completed_at is not null')->orderBy('due_at')->paginate(15)]);
    }

    public function create(Request $r) { return view('followups.form', $this->formData($r, new FollowUp)); }
    public function store(Request $r) { $d = $this->validated($r); $d['agency_id'] = $r->user()->agency_id; FollowUp::create($d); return redirect()->route('followups.index')->with('success', 'Follow-up created.'); }
    public function edit(Request $r, FollowUp $followup) { $this->own($r, $followup); return view('followups.form', $this->formData($r, $followup)); }
    public function update(Request $r, FollowUp $followup) { $this->own($r, $followup); $followup->update($this->validated($r)); return redirect()->route('followups.index')->with('success', 'Follow-up updated.'); }
    public function destroy(Request $r, FollowUp $followup) { $this->own($r, $followup); $followup->delete(); return back()->with('success', 'Follow-up deleted.'); }
    public function complete(Request $r, FollowUp $followup) { $this->own($r, $followup); $followup->update(['completed_at' => $followup->completed_at ? null : now()]); return back()->with('success', 'Follow-up status updated.'); }

    private function formData(Request $r, FollowUp $f): array
    {
        $id = $r->user()->agency_id;
        $customers = Customer::where('agency_id', $id);
        $policies = Policy::where('agency_id', $id);
        if ($r->user()->role === 'agent') {
            $customers->where('assigned_agent_id', $r->user()->id);
            $policies->where('assigned_agent_id', $r->user()->id);
        }
        return ['followUp' => $f, 'customers' => $customers->orderBy('name')->get(), 'policies' => $policies->orderBy('policy_number')->get()];
    }

    private function own(Request $r, FollowUp $f): void
    {
        abort_unless($f->agency_id === $r->user()->agency_id, 404);
        if ($r->user()->role === 'agent') {
            $f->loadMissing(['customer', 'policy']);
            $customerAllowed = ! $f->customer_id || $f->customer?->assigned_agent_id === $r->user()->id;
            $policyAllowed = ! $f->policy_id || $f->policy?->assigned_agent_id === $r->user()->id;
            abort_unless(($f->customer_id || $f->policy_id) && $customerAllowed && $policyAllowed, 404);
        }
    }

    private function validated(Request $r): array
    {
        $id = $r->user()->agency_id;
        $customerRule = Rule::exists('customers', 'id')->where('agency_id', $id);
        $policyRule = Rule::exists('policies', 'id')->where('agency_id', $id);
        if ($r->user()->role === 'agent') {
            $customerRule->where('assigned_agent_id', $r->user()->id);
            $policyRule->where('assigned_agent_id', $r->user()->id);
        }
        $data = $r->validate([
            'customer_id' => ['nullable', 'integer', $customerRule],
            'policy_id' => ['nullable', 'integer', $policyRule],
            'title' => 'required|string|max:180',
            'description' => 'nullable|string|max:3000',
            'due_at' => 'required|date',
        ]);
        if ($r->user()->role === 'agent' && empty($data['customer_id']) && empty($data['policy_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['customer_id' => 'Choose a customer or policy assigned to you.']);
        }
        return $data;
    }
}

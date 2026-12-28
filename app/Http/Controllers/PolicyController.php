<?php

namespace App\\Http\\Controllers;

use App\\Models\\Customer;
use App\\Models\\Insurer;
use App\\Models\\Policy;
use App\\Models\\Product;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class PolicyController extends Controller
{
    public function index(Request $r)
    {
        $query = Policy::where('agency_id', $r->user()->agency_id)->with(['customer', 'insurer', 'product', 'assignedAgent']);
        if ($r->user()->role === 'agent') {
            $query->where('assigned_agent_id', $r->user()->id);
        }
        return view('policies.index', ['policies' => $query->latest()->paginate(15)]);
    }

    public function create(Request $r)
    {
        return view('policies.form', $this->formData($r, new Policy));
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        $customer = Customer::where('agency_id', $r->user()->agency_id)->findOrFail($data['customer_id']);
        $data['agency_id'] = $r->user()->agency_id;
        $data['assigned_agent_id'] = $customer->assigned_agent_id ?: ($r->user()->role === 'agent' ? $r->user()->id : null);
        Policy::create($data);

        return redirect()->route('policies.index')->with('success', 'Policy created.');
    }

    public function edit(Request $r, Policy $policy)
    {
        $this->own($r, $policy);
        return view('policies.form', $this->formData($r, $policy));
    }

    public function update(Request $r, Policy $policy)
    {
        $this->own($r, $policy);
        $data = $this->validated($r);
        $customer = Customer::where('agency_id', $r->user()->agency_id)->findOrFail($data['customer_id']);
        $data['assigned_agent_id'] = $customer->assigned_agent_id ?: ($r->user()->role === 'agent' ? $r->user()->id : null);
        $policy->update($data);

        return redirect()->route('policies.index')->with('success', 'Policy updated.');
    }

    public function destroy(Request $r, Policy $policy)
    {
        $this->own($r, $policy);
        $policy->delete();
        return back()->with('success', 'Policy deleted.');
    }

    private function formData(Request $r, Policy $p): array
    {
        $id = $r->user()->agency_id;
        $customers = Customer::where('agency_id', $id);
        if ($r->user()->role === 'agent') {
            $customers->where('assigned_agent_id', $r->user()->id);
        }

        return [
            'policy' => $p,
            'customers' => $customers->orderBy('name')->get(),
            'insurers' => Insurer::where('agency_id', $id)->orderBy('name')->get(),
            'products' => Product::where('agency_id', $id)->orderBy('name')->get(),
        ];
    }

    private function own(Request $r, Policy $p): void
    {
        abort_unless($p->agency_id === $r->user()->agency_id, 404);
        if ($r->user()->role === 'agent') {
            abort_unless($p->assigned_agent_id === $r->user()->id, 404);
        }
    }

    private function validated(Request $r): array
    {
        $id = $r->user()->agency_id;
        $customerRule = Rule::exists('customers', 'id')->where('agency_id', $id);
        if ($r->user()->role === 'agent') {
            $customerRule->where('assigned_agent_id', $r->user()->id);
        }

        return $r->validate([
            'customer_id' => ['required', 'integer', $customerRule],
            'insurer_id' => ['required', 'integer', Rule::exists('insurers', 'id')->where('agency_id', $id)],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('agency_id', $id)->where('insurer_id', $r->input('insurer_id'))],
            'policy_number' => 'required|string|max:100',
            'premium_amount' => 'required|numeric|min:0.01|max:9999999999',
            'frequency' => ['required', Rule::in(['monthly', 'quarterly', 'half_yearly', 'annual', 'single'])],
            'start_date' => 'nullable|date',
            'renewal_date' => 'required|date',
            'status' => ['required', Rule::in(['active', 'pending', 'lapsed', 'cancelled'])],
            'notes' => 'nullable|string|max:5000',
        ]);
    }
}

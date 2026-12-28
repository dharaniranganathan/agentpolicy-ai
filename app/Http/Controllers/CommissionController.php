<?php

namespace App\Http\Controllers;

use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\Insurer;
use App\Models\Policy;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $entriesQuery = CommissionEntry::where('agency_id', $agencyId);
        $policiesQuery = Policy::where('agency_id', $agencyId);

        if ($request->user()->role === 'agent') {
            $entriesQuery->whereHas('policy', fn ($query) => $query->where('assigned_agent_id', $request->user()->id));
            $policiesQuery->where('assigned_agent_id', $request->user()->id);
        }

        return view('commissions.index', [
            'rules' => CommissionRule::where('agency_id', $agencyId)->with(['insurer', 'product'])->latest()->get(),
            'entries' => (clone $entriesQuery)->with('policy.customer', 'policy.insurer', 'rule')->latest()->paginate(20),
            'insurers' => Insurer::where('agency_id', $agencyId)->orderBy('name')->get(),
            'products' => Product::where('agency_id', $agencyId)->orderBy('name')->get(),
            'policiesWithoutCommission' => (clone $policiesQuery)->whereDoesntHave('commissionEntry')->count(),
            'totals' => [
                'expected' => (clone $entriesQuery)->sum('expected_amount'),
                'received' => (clone $entriesQuery)->sum('received_amount'),
                'pending' => (clone $entriesQuery)->sum(DB::raw('expected_amount - received_amount')),
            ],
        ]);
    }

    public function storeRule(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'insurer_id' => ['nullable', 'integer', Rule::exists('insurers', 'id')->where('agency_id', $agencyId)],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('agency_id', $agencyId)],
            'rate_percent' => 'required|numeric|min:0.0001|max:100',
        ]);
        if (!empty($data['product_id'])) {
            $product = Product::where('agency_id', $agencyId)->findOrFail($data['product_id']);
            if (!empty($data['insurer_id']) && (int) $product->insurer_id !== (int) $data['insurer_id']) {
                return back()->withErrors(['product_id' => 'Selected product does not belong to the selected insurer.'])->withInput();
            }
            $data['insurer_id'] = $product->insurer_id;
        }
        CommissionRule::create($data + ['agency_id' => $agencyId, 'is_active' => true]);
        return back()->with('success', 'Commission rule saved.');
    }

    public function generate(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $rules = CommissionRule::where('agency_id', $agencyId)->where('is_active', true)->orderByRaw('CASE WHEN product_id IS NULL THEN 1 ELSE 0 END')->orderByRaw('CASE WHEN insurer_id IS NULL THEN 1 ELSE 0 END')->get();
        $created = 0;

        DB::transaction(function () use ($agencyId, $rules, &$created) {
            $policies = Policy::where('agency_id', $agencyId)->where('status', 'active')->whereDoesntHave('commissionEntry')->with('product')->lockForUpdate()->get();
            foreach ($policies as $policy) {
                $rule = $rules->first(fn ($r) => $r->product_id && $r->product_id === $policy->product_id)
                    ?? $rules->first(fn ($r) => $r->insurer_id && $r->insurer_id === $policy->insurer_id)
                    ?? $rules->first(fn ($r) => !$r->insurer_id && !$r->product_id);
                if (!$rule) continue;
                $basis = round((float) $policy->premium_amount, 2);
                $expected = round($basis * (float) $rule->rate_percent / 100, 2);
                CommissionEntry::create([
                    'agency_id' => $agencyId, 'policy_id' => $policy->id, 'commission_rule_id' => $rule->id,
                    'premium_basis' => $basis, 'rate_percent' => $rule->rate_percent, 'expected_amount' => $expected,
                    'received_amount' => 0, 'status' => 'pending',
                ]);
                $created++;
            }
        }, 3);

        return back()->with('success', $created . ' commission entries generated. Rules are applied by product, then insurer, then agency-wide default.');
    }

    public function recordReceived(Request $request, CommissionEntry $entry)
    {
        abort_unless($entry->agency_id === $request->user()->agency_id, 404);
        $data = $request->validate([
            'received_amount' => 'required|numeric|min:0.01',
            'received_at' => 'required|date',
            'reference' => 'nullable|string|max:120',
        ]);
        $remaining = round((float) $entry->expected_amount - (float) $entry->received_amount, 2);
        if ((float) $data['received_amount'] > $remaining) {
            return back()->withErrors(['received_amount' => 'Received amount cannot exceed the remaining commission.'])->withInput();
        }
        $newReceived = round((float) $entry->received_amount + (float) $data['received_amount'], 2);
        $entry->update([
            'received_amount' => $newReceived,
            'received_at' => $data['received_at'],
            'reference' => $data['reference'] ?? $entry->reference,
            'status' => $newReceived >= (float) $entry->expected_amount ? 'received' : 'partial',
        ]);
        return back()->with('success', 'Commission receipt updated.');
    }
}

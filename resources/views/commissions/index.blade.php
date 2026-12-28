@extends('layouts.app')
@section('title','Commission management')
@section('content')
<div class="head"><div><h1>Commission management</h1><p class="muted">Configure rates, calculate expected commission and reconcile receipts.</p></div>
<form method="post" action="{{ route('commissions.generate') }}">@csrf<button class="btn">Generate from active policies ({{ $policiesWithoutCommission }})</button></form></div>
<div class="stats">
<div class="card stat"><span class="muted">Expected</span><strong>₹{{ number_format((float)$totals['expected'],2) }}</strong></div>
<div class="card stat"><span class="muted">Received</span><strong>₹{{ number_format((float)$totals['received'],2) }}</strong></div>
<div class="card stat"><span class="muted">Pending</span><strong>₹{{ number_format((float)$totals['pending'],2) }}</strong></div>
</div>
<div class="card"><h2>Add commission rule</h2><p class="muted">More specific rules take priority: product, insurer, then agency-wide default.</p>
<form method="post" action="{{ route('commissions.rules.store') }}">@csrf
<div class="grid2">
<div class="field"><label>Rule name *</label><input name="name" maxlength="120" required placeholder="e.g. Health policy standard"></div>
<div class="field"><label>Insurer (optional)</label><select name="insurer_id"><option value="">All insurers</option>@foreach($insurers as $insurer)<option value="{{ $insurer->id }}">{{ $insurer->name }}</option>@endforeach</select></div>
<div class="field"><label>Product (optional)</label><select name="product_id"><option value="">All products</option>@foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }}</option>@endforeach</select></div>
<div class="field"><label>Commission rate (%) *</label><input type="number" name="rate_percent" min="0.0001" max="100" step="0.0001" required placeholder="e.g. 12.5"></div>
</div><button class="btn">Save rule</button></form></div>
<div class="card tablewrap"><h2>Commission rules</h2><table><thead><tr><th>Rule</th><th>Insurer</th><th>Product</th><th>Rate</th><th>Status</th></tr></thead><tbody>
@forelse($rules as $rule)<tr><td>{{ $rule->name }}</td><td>{{ $rule->insurer?->name ?? 'All' }}</td><td>{{ $rule->product?->name ?? 'All' }}</td><td>{{ number_format((float)$rule->rate_percent,4) }}%</td><td>{{ $rule->is_active ? 'Active' : 'Inactive' }}</td></tr>@empty<tr><td colspan="5" class="muted">No commission rules yet.</td></tr>@endforelse
</tbody></table></div>
<div class="card tablewrap"><h2>Commission ledger</h2><table><thead><tr><th>Policy / customer</th><th>Premium basis</th><th>Rate</th><th>Expected</th><th>Received</th><th>Balance</th><th>Reconcile receipt</th></tr></thead><tbody>
@forelse($entries as $entry)<tr><td>{{ $entry->policy->policy_number }}<br><span class="muted">{{ $entry->policy->customer->name }} · {{ $entry->policy->insurer->name }}</span></td><td>₹{{ number_format((float)$entry->premium_basis,2) }}</td><td>{{ number_format((float)$entry->rate_percent,4) }}%</td><td>₹{{ number_format((float)$entry->expected_amount,2) }}</td><td>₹{{ number_format((float)$entry->received_amount,2) }}</td><td>₹{{ number_format(max(0,(float)$entry->expected_amount-(float)$entry->received_amount),2) }}</td><td>
@if((float)$entry->received_amount < (float)$entry->expected_amount)
<form class="actions" method="post" action="{{ route('commissions.received',$entry) }}">@csrf
<input style="max-width:100px" type="number" name="received_amount" min="0.01" max="{{ number_format((float)$entry->expected_amount-(float)$entry->received_amount,2,'.','') }}" step="0.01" placeholder="Amount" required>
<input style="max-width:135px" type="date" name="received_at" value="{{ now()->toDateString() }}" required>
<input style="max-width:110px" name="reference" placeholder="Reference">
<button class="btn small">Save</button></form>
@else<span class="badge">Received</span>@endif
</td></tr>@empty<tr><td colspan="7" class="muted">No commission entries generated.</td></tr>@endforelse
</tbody></table><div class="pagination">{{ $entries->links() }}</div></div>
@endsection

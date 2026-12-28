@extends('layouts.app')
@section('title','Premium collections')
@section('content')
<div class="head"><div><h1>Premium collections</h1><p class="muted">Track premium dues, multiple instalments and receipt history.</p></div></div>
<div class="card"><h2>Add premium due</h2><form method="post" action="{{ route('payments.store') }}">@csrf
<div class="grid2"><div class="field"><label>Policy *</label><select name="policy_id" required><option value="">Select policy</option>@foreach($policies as $p)<option value="{{ $p->id }}">{{ $p->policy_number }} — {{ $p->customer->name }}</option>@endforeach</select></div><div class="field"><label>Amount due (₹) *</label><input type="number" name="amount_due" min="0.01" step="0.01" required></div><div class="field"><label>Due date *</label><input type="date" name="due_date" required></div><div class="field"><label>Notes</label><input name="notes" maxlength="2000"></div></div><button class="btn">Add due</button></form></div>
<div class="card tablewrap"><h2>Payment schedule and collection history</h2><table><thead><tr><th>Policy / customer</th><th>Due date</th><th>Due</th><th>Collected</th><th>Balance</th><th>Status</th><th>Record collection</th></tr></thead><tbody>
@forelse($payments as $p)
<tr>
<td>{{ $p->policy->policy_number }}<br><span class="muted">{{ $p->policy->customer->name }}</span></td>
<td>{{ $p->due_date->format('d M Y') }}</td>
<td>₹{{ number_format((float)$p->amount_due,2) }}</td>
<td>₹{{ number_format((float)$p->paid_amount,2) }}</td>
<td>₹{{ number_format(max(0,(float)$p->amount_due-(float)$p->paid_amount),2) }}</td>
<td><span class="badge">{{ ucfirst($p->status) }}</span></td>
<td>
@if((float)$p->paid_amount < (float)$p->amount_due)
<form method="post" action="{{ route('payments.mark-paid',$p) }}" class="actions">@csrf
<input style="max-width:105px" type="number" name="amount_received" step="0.01" min="0.01" max="{{ number_format((float)$p->amount_due-(float)$p->paid_amount,2,'.','') }}" placeholder="Amount" required>
<select style="max-width:125px" name="payment_method" required><option value="cash">Cash</option><option value="upi">UPI</option><option value="bank_transfer">Bank transfer</option><option value="card">Card</option><option value="cheque">Cheque</option><option value="other">Other</option></select>
<input style="max-width:135px" type="date" name="received_at" value="{{ now()->toDateString() }}" required>
<input style="max-width:120px" name="external_reference" placeholder="UPI / bank ref">
<button class="btn small">Save receipt</button></form>
@else<span class="muted">Fully collected</span>@endif
</td></tr>
@if($p->collectionTransactions->isNotEmpty())
<tr><td colspan="7"><details><summary>Receipt history ({{ $p->collectionTransactions->count() }})</summary>
<div style="overflow:auto"><table><thead><tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>Recorded by</th></tr></thead><tbody>
@foreach($p->collectionTransactions as $tx)
<tr><td>{{ $tx->receipt_number }}</td><td>{{ $tx->received_at->format('d M Y H:i') }}</td><td>₹{{ number_format((float)$tx->amount,2) }}</td><td>{{ ucfirst(str_replace('_',' ',$tx->payment_method)) }}</td><td>{{ $tx->external_reference ?: '—' }}</td><td>{{ $tx->recorder?->name ?: '—' }}</td></tr>
@endforeach
</tbody></table></div></details></td></tr>
@endif
@empty<tr><td colspan="7" class="muted">No premium due items recorded.</td></tr>@endforelse
</tbody></table><div class="pagination">{{ $payments->links() }}</div></div>
@endsection

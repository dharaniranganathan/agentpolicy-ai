@extends('layouts.app')
@section('title','Income and expenses')
@section('content')
<div class="head"><div><h1>Income and expenses</h1><p class="muted">Agency cashbook. Premium collections are tracked separately from agency revenue.</p></div></div>
<div class="stats">
<div class="card stat"><span class="muted">Total business income</span><strong>₹{{ number_format((float)$income,2) }}</strong></div>
<div class="card stat"><span class="muted">Total expenses</span><strong>₹{{ number_format((float)$expenses,2) }}</strong></div>
<div class="card stat"><span class="muted">Net cashbook</span><strong>₹{{ number_format((float)$income-(float)$expenses,2) }}</strong></div>
<div class="card stat"><span class="muted">This month net</span><strong>₹{{ number_format((float)$monthIncome-(float)$monthExpenses,2) }}</strong></div>
</div>
<div class="card"><h2>Record income or expense</h2><form method="post" action="{{ route('accounting.store') }}">@csrf
<div class="grid2">
<div class="field"><label>Entry type *</label><select name="entry_type" required><option value="income">Income</option><option value="expense">Expense</option></select></div>
<div class="field"><label>Category *</label><input name="category" maxlength="80" placeholder="Commission / Rent / Travel" required></div>
<div class="field"><label>Description *</label><input name="description" maxlength="255" required></div>
<div class="field"><label>Amount (₹) *</label><input type="number" name="amount" min="0.01" step="0.01" required></div>
<div class="field"><label>Date *</label><input type="date" name="entry_date" value="{{ now()->toDateString() }}" required></div>
<div class="field"><label>Payment method *</label><select name="payment_method" required><option value="cash">Cash</option><option value="upi">UPI</option><option value="bank_transfer">Bank transfer</option><option value="card">Card</option><option value="cheque">Cheque</option><option value="other">Other</option></select></div>
<div class="field"><label>Reference</label><input name="reference" maxlength="120"></div>
</div><button class="btn">Save entry</button></form></div>
<div class="card tablewrap"><h2>Cashbook history</h2><table><thead><tr><th>Date</th><th>Type</th><th>Category / description</th><th>Amount</th><th>Method</th><th>Reference</th></tr></thead><tbody>
@forelse($entries as $entry)<tr><td>{{ $entry->entry_date->format('d M Y') }}</td><td><span class="badge">{{ ucfirst($entry->entry_type) }}</span></td><td>{{ $entry->category }}<br><span class="muted">{{ $entry->description }}</span></td><td>{{ $entry->entry_type === 'income' ? '+' : '−' }}₹{{ number_format((float)$entry->amount,2) }}</td><td>{{ ucfirst(str_replace('_',' ',$entry->payment_method)) }}</td><td>{{ $entry->reference ?: '—' }}</td></tr>@empty<tr><td colspan="6" class="muted">No cashbook entries recorded.</td></tr>@endforelse
</tbody></table><div class="pagination">{{ $entries->links() }}</div></div>
@endsection

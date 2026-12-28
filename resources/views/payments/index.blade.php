@extends('layouts.app')
@section('title','Premium collections')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/payments.css') }}">
@endpush
@section('content')
<div class="payments-page">
    <header class="page-heading">
        <div>
            <h1>Premium collections</h1>
            <p>Manage premium dues, record partial payments and track every receipt.</p>
        </div>
    </header>

    <section class="payment-panel">
        <div class="panel-heading">
            <div>
                <h2>Add a premium due</h2>
                <p>Create a scheduled collection against an existing policy.</p>
            </div>
        </div>
        <form method="post" action="{{ route('payments.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="payment-policy">Policy <span aria-hidden="true">*</span></label>
                    <select id="payment-policy" name="policy_id" required>
                        <option value="">Select a policy</option>
                        @foreach($policies as $p)
                            <option value="{{ $p->id }}" @selected(old('policy_id') == $p->id)>{{ $p->policy_number }} — {{ $p->customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="payment-amount">Amount due (₹) <span aria-hidden="true">*</span></label>
                    <input id="payment-amount" type="number" name="amount_due" value="{{ old('amount_due') }}" min="0.01" step="0.01" placeholder="Enter amount" required>
                </div>
                <div class="field">
                    <label for="payment-due-date">Due date <span aria-hidden="true">*</span></label>
                    <input id="payment-due-date" type="date" name="due_date" value="{{ old('due_date') }}" required>
                </div>
                <div class="field">
                    <label for="payment-notes">Notes</label>
                    <input id="payment-notes" name="notes" value="{{ old('notes') }}" maxlength="2000" placeholder="Optional note">
                </div>
            </div>
            <div class="form-footer"><button class="btn primary" type="submit">＋ Add premium due</button></div>
        </form>
    </section>

    <section class="payment-panel table-panel">
        <div class="table-title">
            <h2>Payment schedule</h2>
            <p>Outstanding balances, collection status and receipt history.</p>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Policy / customer</th>
                        <th>Due date</th>
                        <th>Due amount</th>
                        <th>Collected</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Record collection</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        @php
                            $balance = max(0, (float) $p->amount_due - (float) $p->paid_amount);
                            $statusClass = match(strtolower($p->status)) {
                                'paid' => 'paid',
                                'partial', 'partially_paid' => 'partial',
                                'overdue' => 'overdue',
                                default => '',
                            };
                        @endphp
                        <tr>
                            <td>
                                <span class="customer-name">{{ $p->policy->customer->name }}</span>
                                <span class="policy-number">{{ $p->policy->policy_number }}</span>
                            </td>
                            <td>{{ $p->due_date->format('d M Y') }}</td>
                            <td class="money">₹{{ number_format((float) $p->amount_due, 2) }}</td>
                            <td class="money">₹{{ number_format((float) $p->paid_amount, 2) }}</td>
                            <td class="money balance">₹{{ number_format($balance, 2) }}</td>
                            <td><span class="status {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span></td>
                            <td>
                                @if($balance > 0)
                                    <form method="post" action="{{ route('payments.mark-paid', $p) }}" class="receipt-form">
                                        @csrf
                                        <input type="number" name="amount_received" step="0.01" min="0.01" max="{{ number_format($balance, 2, '.', '') }}" placeholder="Amount ₹" aria-label="Amount received" required>
                                        <select name="payment_method" aria-label="Payment method" required>
                                            <option value="cash">Cash</option>
                                            <option value="upi">UPI</option>
                                            <option value="bank_transfer">Bank transfer</option>
                                            <option value="card">Card</option>
                                            <option value="cheque">Cheque</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <input type="date" name="received_at" value="{{ now()->toDateString() }}" aria-label="Received date" required>
                                        <input name="external_reference" maxlength="255" placeholder="Reference" aria-label="UPI or bank reference">
                                        <button class="btn primary" type="submit">Save receipt</button>
                                    </form>
                                @else
                                    <span class="status paid">Fully collected</span>
                                @endif
                            </td>
                        </tr>
                        @if($p->collectionTransactions->isNotEmpty())
                            <tr class="history-row">
                                <td colspan="7">
                                    <details>
                                        <summary>View {{ $p->collectionTransactions->count() }} receipt(s)</summary>
                                        <div class="table-scroll">
                                            <table class="history-table">
                                                <thead><tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>Recorded by</th></tr></thead>
                                                <tbody>
                                                    @foreach($p->collectionTransactions as $tx)
                                                        <tr>
                                                            <td>{{ $tx->receipt_number }}</td>
                                                            <td>{{ $tx->received_at->format('d M Y, H:i') }}</td>
                                                            <td class="money">₹{{ number_format((float) $tx->amount, 2) }}</td>
                                                            <td>{{ ucfirst(str_replace('_', ' ', $tx->payment_method)) }}</td>
                                                            <td>{{ $tx->external_reference ?: '—' }}</td>
                                                            <td>{{ $tx->recorder?->name ?: '—' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="7" class="empty-state">No premium dues found. Add a due above to start tracking collections.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $payments->links() }}</div>
    </section>
</div>
@endsection

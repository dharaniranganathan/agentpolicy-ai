@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<style>
.dashboard{--ink:#14233b;--muted:#718096;--line:#e8edf4;--blue:#3568df;--teal:#13a88a;color:var(--ink)}
.dashboard .welcome{display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap;margin:4px 0 24px}
.dashboard .eyebrow{font-size:11px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;color:#6680aa;margin-bottom:8px}
.dashboard h1{font-size:clamp(25px,3vw,34px);letter-spacing:-.04em;font-weight:800;margin:0 0 6px}
.dashboard .sub{color:var(--muted);font-size:14px}
.dashboard .btn{box-shadow:0 8px 18px #3568df26;padding:12px 17px;border-radius:11px}
.dashboard .quick{display:flex;gap:8px;flex-wrap:wrap}
.dashboard .quick a{font-size:12px;font-weight:700;text-decoration:none;color:#38527a;background:#edf3ff;padding:8px 11px;border-radius:9px}
.dashboard .metric-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:17px}
.dashboard .metric{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px;box-shadow:0 5px 18px #17203308;min-width:0}
.dashboard .metric-top{display:flex;align-items:center;justify-content:space-between;gap:8px;color:var(--muted);font-size:12px;font-weight:700}
.dashboard .metric-icon{width:34px;height:34px;border-radius:11px;display:grid;place-items:center;font-size:16px;background:#eef3ff}
.dashboard .metric strong{display:block;font-size:clamp(22px,2.5vw,29px);letter-spacing:-.04em;margin:13px 0 4px;white-space:nowrap}
.dashboard .metric small{font-size:11px;color:var(--muted)}
.dashboard .metric.blue .metric-icon{background:#edf2ff}.dashboard .metric.teal .metric-icon{background:#e8f8f4}.dashboard .metric.orange .metric-icon{background:#fff4e8}.dashboard .metric.purple .metric-icon{background:#f3efff}
.dashboard .panel-grid{display:grid;grid-template-columns:minmax(0,1.45fr) minmax(270px,.85fr);gap:16px;margin-bottom:16px}
.dashboard .panel{background:#fff;border:1px solid var(--line);border-radius:16px;padding:19px;box-shadow:0 5px 18px #17203308;min-width:0}
.dashboard .panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px}
.dashboard h2{font-size:16px;letter-spacing:-.02em;margin:0 0 4px}.dashboard .panel-head p{margin:0;color:var(--muted);font-size:12px}
.dashboard .text-link{color:#3568df;text-decoration:none;font-size:12px;font-weight:800;white-space:nowrap}
.dashboard .chart{height:174px;display:flex;align-items:end;gap:clamp(8px,2vw,19px);padding:10px 4px 0;border-bottom:1px solid var(--line)}
.dashboard .bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:end;height:100%;gap:8px;min-width:0}
.dashboard .bar{width:min(100%,34px);min-height:4px;border-radius:8px 8px 3px 3px;background:linear-gradient(180deg,#7da4ff,#3568df);box-shadow:0 5px 12px #3568df22}
.dashboard .bar.current{background:linear-gradient(180deg,#49d2b4,#12a88a)}
.dashboard .bar-label{font-size:11px;color:var(--muted)}
.dashboard .chart-note{font-size:11px;color:var(--muted);margin-top:12px}
.dashboard .insight{background:linear-gradient(135deg,#172b4d,#254d86);color:#fff;border-radius:14px;padding:17px;margin-top:15px}
.dashboard .insight span{font-size:11px;color:#b8c9e7}.dashboard .insight strong{display:block;font-size:24px;margin:6px 0}.dashboard .insight small{font-size:11px;color:#d5e0f3}
.dashboard .renewal-list,.dashboard .task-list,.dashboard .activity-list{display:flex;flex-direction:column;gap:0}
.dashboard .list-row{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #eff2f6}
.dashboard .list-row:last-child{border-bottom:0;padding-bottom:0}
.dashboard .person{display:flex;align-items:center;gap:10px;min-width:0}
.dashboard .avatar{width:36px;height:36px;flex:0 0 36px;border-radius:12px;display:grid;place-items:center;background:#edf3ff;color:#315fc0;font-weight:800;font-size:12px}
.dashboard .row-main{min-width:0}.dashboard .row-main strong{display:block;font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.dashboard .row-main small{display:block;color:var(--muted);font-size:11px;margin-top:3px}
.dashboard .amount{text-align:right;white-space:nowrap;font-size:12px;font-weight:800}.dashboard .amount small{display:block;color:var(--muted);font-weight:500;font-size:10px;margin-top:3px}
.dashboard .pill{font-size:10px;font-weight:800;border-radius:30px;padding:5px 8px;white-space:nowrap;background:#fff4e5;color:#a65d09}.dashboard .pill.red{background:#fff0ef;color:#bd342b}.dashboard .pill.green{background:#e8f8f1;color:#16835e}
.dashboard .empty{color:var(--muted);font-size:12px;padding:15px 0}
.dashboard .bottom-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.dashboard .finance-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #eff2f6;font-size:12px}.dashboard .finance-row:last-child{border:0}.dashboard .finance-row strong{font-size:13px}
@media(max-width:900px){.dashboard .metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard .panel-grid{grid-template-columns:1fr}}
@media(max-width:560px){.dashboard .metric-grid{gap:9px}.dashboard .metric{padding:13px;border-radius:13px}.dashboard .metric strong{font-size:22px}.dashboard .panel{padding:15px;border-radius:13px}.dashboard .bottom-grid{grid-template-columns:1fr}.dashboard .welcome{align-items:flex-start}.dashboard .welcome .btn{width:100%;text-align:center}.dashboard .chart{height:145px}}
</style>
<div class="dashboard">
    <section class="welcome">
        <div>
            <div class="eyebrow">Your business at a glance</div>
            <h1>Good {{ now()->format('H') < 12 ? 'morning' : (now()->format('H') < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }}</h1>
            <div class="sub">{{ auth()->user()->agency->name }} <span style="padding:0 5px">·</span> {{ now()->format('l, d F Y') }}</div>
        </div>
        <a class="btn" href="{{ route('policies.create') }}">＋ Add new policy</a>
    </section>

    <div class="quick" style="margin-bottom:16px">
        <a href="{{ route('customers.create') }}">＋ Customer</a>
        <a href="{{ route('payments.index') }}">↗ Collect premium</a>
        <a href="{{ route('followups.create') }}">＋ Follow-up</a>
        <a href="{{ route('accounting.index') }}">₹ Add expense / income</a>
    </div>

    <section class="metric-grid">
        <article class="metric blue"><div class="metric-top"><span>Active policies</span><span class="metric-icon">▣</span></div><strong>{{ number_format($activePolicies) }}</strong><small>Policies currently in force</small></article>
        <article class="metric teal"><div class="metric-top"><span>Premium collected</span><span class="metric-icon">₹</span></div><strong>₹{{ number_format((float) $monthCollections, 0) }}</strong><small>Collected this month</small></article>
        <article class="metric orange"><div class="metric-top"><span>Renewals due</span><span class="metric-icon">◷</span></div><strong>{{ number_format($renewalsCount) }}</strong><small>Within the next 30 days</small></article>
        <article class="metric purple"><div class="metric-top"><span>Pending commission</span><span class="metric-icon">↗</span></div><strong>₹{{ number_format(max(0, (float) $pendingCommission), 0) }}</strong><small>Expected but not yet received</small></article>
    </section>

    <section class="panel-grid">
        <article class="panel">
            <div class="panel-head"><div><h2>Collection performance</h2><p>Posted premium receipts · last 6 months</p></div><a class="text-link" href="{{ route('payments.index') }}">View ledger →</a></div>
            <div class="chart">
                @foreach($monthlyCollections as $index => $month)
                    <div class="bar-wrap">
                        <div class="bar {{ $index === 5 ? 'current' : '' }}" style="height:{{ max(3, ((float) $month['amount'] / $maxCollection) * 100) }}%" title="₹{{ number_format((float) $month['amount'], 2) }}"></div>
                        <span class="bar-label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="chart-note">Amounts are calculated from posted collection transactions in your agency ledger.</div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h2>Financial snapshot</h2><p>Cashbook · {{ now()->format('F Y') }}</p></div><a class="text-link" href="{{ route('accounting.index') }}">Open books →</a></div>
            <div class="finance-row"><span>Income recorded</span><strong style="color:#16835e">₹{{ number_format((float) $monthIncome, 2) }}</strong></div>
            <div class="finance-row"><span>Expenses recorded</span><strong style="color:#bd554b">₹{{ number_format((float) $monthExpenses, 2) }}</strong></div>
            <div class="finance-row"><span>Net cashbook movement</span><strong>₹{{ number_format((float) $monthIncome - (float) $monthExpenses, 2) }}</strong></div>
            <div class="insight"><span>Customer portfolio</span><strong>{{ number_format($totalCustomers) }} customers</strong><small>Keep every conversation and renewal follow-up organised.</small></div>
        </article>
    </section>

    <section class="bottom-grid">
        <article class="panel">
            <div class="panel-head"><div><h2>Upcoming renewals</h2><p>Prioritise customers before policies expire</p></div><a class="text-link" href="{{ route('policies.index') }}">All policies →</a></div>
            <div class="renewal-list">
                @forelse($renewals as $policy)
                    @php($daysLeft = now()->startOfDay()->diffInDays($policy->renewal_date, false))
                    <div class="list-row">
                        <div class="person"><div class="avatar">{{ strtoupper(substr($policy->customer->name ?? 'C', 0, 1)) }}</div><div class="row-main"><strong>{{ $policy->customer->name ?? 'Customer' }}</strong><small>{{ $policy->insurer->name ?? 'Insurer' }} · {{ $policy->policy_number }}</small></div></div>
                        <div class="amount"><span class="pill {{ $daysLeft <= 7 ? 'red' : '' }}">{{ $daysLeft <= 0 ? 'Due today' : $daysLeft.' days left' }}</span><small>{{ $policy->renewal_date->format('d M Y') }}</small></div>
                    </div>
                @empty
                    <div class="empty">You're clear. No renewals are due in the next 30 days.</div>
                @endforelse
            </div>
        </article>
        <article class="panel">
            <div class="panel-head"><div><h2>Follow-up priorities</h2><p>Next customer actions</p></div><a class="text-link" href="{{ route('followups.index') }}">All tasks →</a></div>
            <div class="task-list">
                @forelse($upcomingFollowUps as $followUp)
                    <div class="list-row">
                        <div class="person"><div class="avatar">✓</div><div class="row-main"><strong>{{ $followUp->title }}</strong><small>{{ $followUp->customer?->name ?? 'No customer linked' }} · {{ $followUp->due_at->format('d M, h:i A') }}</small></div></div>
                        <span class="pill {{ $followUp->due_at->isPast() ? 'red' : 'green' }}">{{ $followUp->due_at->isPast() ? 'Overdue' : 'Upcoming' }}</span>
                    </div>
                @empty
                    <div class="empty">No pending follow-ups. Add a reminder to stay connected.</div>
                @endforelse
            </div>
            @if($overdueFollowUps > 0)
                <div style="margin-top:14px;padding:11px 12px;background:#fff2ef;color:#ad382f;border-radius:10px;font-size:12px;font-weight:700">⚠ {{ $overdueFollowUps }} overdue follow-up{{ $overdueFollowUps === 1 ? '' : 's' }} need attention.</div>
            @endif
        </article>
    </section>

    <section class="panel" style="margin-top:16px">
        <div class="panel-head"><div><h2>Latest premium receipts</h2><p>Recent posted transactions</p></div><a class="text-link" href="{{ route('payments.index') }}">Full transaction history →</a></div>
        <div class="activity-list">
            @forelse($recentCollections as $receipt)
                <div class="list-row">
                    <div class="person"><div class="avatar" style="background:#e8f8f1;color:#16835e">₹</div><div class="row-main"><strong>{{ $receipt->premiumPayment?->policy?->customer?->name ?? 'Premium payment' }}</strong><small>{{ $receipt->receipt_number }} · {{ $receipt->received_at->format('d M Y, h:i A') }}</small></div></div>
                    <div class="amount" style="color:#16835e">+ ₹{{ number_format((float) $receipt->amount, 2) }}<small>Posted receipt</small></div>
                </div>
            @empty
                <div class="empty">No premium receipts recorded yet. Posted collections will appear here.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection

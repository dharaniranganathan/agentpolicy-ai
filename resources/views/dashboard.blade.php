@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="head">
 <div><div class="eyebrow">OVERVIEW</div><h1>Good day, {{ auth()->user()->name }}</h1><div class="welcome">{{ auth()->user()->agency->name }} · Here is your business at a glance.</div></div>
 <div class="quick-actions"><a class="btn secondary" href="{{ route('customers.create') }}">＋ Add customer</a><a class="btn" href="{{ route('policies.create') }}">＋ Add policy</a></div>
</div>
<div class="stats">
 <div class="card stat"><div class="stat-top"><span class="stat-label">Active policies</span><span class="stat-mark">▤</span></div><strong>{{ number_format($activePolicies) }}</strong><a href="{{ route('policies.index') }}">View policy book →</a></div>
 <div class="card stat"><div class="stat-top"><span class="stat-label">Renewals · next 30 days</span><span class="stat-mark">↻</span></div><strong>{{ number_format($renewalsCount) }}</strong><a href="{{ route('policies.index') }}">Review renewals →</a></div>
 <div class="card stat"><div class="stat-top"><span class="stat-label">Overdue follow-ups</span><span class="stat-mark">◷</span></div><strong>{{ number_format($overdueFollowUps) }}</strong><a href="{{ route('followups.index') }}">Clear pending tasks →</a></div>
 <div class="card stat"><div class="stat-top"><span class="stat-label">Collections · this month</span><span class="stat-mark">₹</span></div><strong>₹{{ number_format((float)$monthlyCollections,0) }}</strong><span class="muted" style="font-size:12px">Recorded premium receipts</span></div>
</div>
<div class="grid2">
 <section class="card">
  <div class="section-title"><div><div class="eyebrow">ACTION REQUIRED</div><h2>Upcoming renewals</h2></div><a href="{{ route('policies.index') }}">View all →</a></div>
  @if($renewals->isEmpty())<p class="muted">No renewals due in the next 30 days. You're all caught up.</p>@else
  <div class="tablewrap"><table><thead><tr><th>Policy / customer</th><th>Renewal date</th><th>Premium</th></tr></thead><tbody>
  @foreach($renewals as $p)<tr><td><strong>{{ $p->policy_number }}</strong><br><span class="muted">{{ $p->customer->name }}</span></td><td>{{ $p->renewal_date->format('d M Y') }}</td><td>₹{{ number_format((float)$p->premium_amount,0) }}</td></tr>@endforeach
  </tbody></table></div>@endif
 </section>
 <section class="card">
  <div class="section-title"><div><div class="eyebrow">YOUR WORK QUEUE</div><h2>Next follow-ups</h2></div><a href="{{ route('followups.index') }}">View all →</a></div>
  @if($upcomingFollowUps->isEmpty())<p class="muted">No pending follow-ups. Add a reminder to stay on top of customer conversations.</p>@else
  <div class="tablewrap"><table><thead><tr><th>Task / customer</th><th>Due</th><th>Status</th></tr></thead><tbody>
  @foreach($upcomingFollowUps as $f)<tr><td><strong>{{ $f->title }}</strong><br><span class="muted">{{ $f->customer?->name ?? 'General task' }}</span></td><td>{{ $f->due_at->format('d M, h:i A') }}</td><td><span class="badge">{{ $f->completed_at ? 'Done' : 'Pending' }}</span></td></tr>@endforeach
  </tbody></table></div>@endif
 </section>
</div>
<div class="card">
 <div class="section-title"><div><div class="eyebrow">FINANCIAL WORKSPACE</div><h2>Manage your agency finances</h2><span class="muted" style="font-size:13px">Collections, commissions and operating income in one place.</span></div></div>
 <div class="quick-actions"><a class="btn secondary" href="{{ route('payments.index') }}">Premium collections</a><a class="btn secondary" href="{{ route('commissions.index') }}">Commission tracking</a><a class="btn secondary" href="{{ route('accounting.index') }}">Income &amp; expenses</a></div>
</div>
@endsection
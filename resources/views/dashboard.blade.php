@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="head"><div><h1>Good day, {{ auth()->user()->name }}</h1><div class="muted">{{ auth()->user()->agency->name }} · Your insurance business overview</div></div><a class="btn" href="{{ route('policies.create') }}">+ Add policy</a></div>
<div class="stats">
<div class="card stat"><span class="muted">Active policies</span><strong>{{ number_format($activePolicies) }}</strong><a href="{{ route('policies.index') }}">View policies</a></div>
<div class="card stat"><span class="muted">Renewals in next 30 days</span><strong>{{ number_format($renewals->count()) }}</strong><a href="{{ route('policies.index') }}">Review renewals</a></div>
<div class="card stat"><span class="muted">Overdue follow-ups</span><strong>{{ number_format($overdueFollowUps) }}</strong><a href="{{ route('followups.index') }}">View tasks</a></div>
</div>
<div class="card"><div class="head"><h2>Upcoming renewals</h2><a href="{{ route('policies.index') }}">All policies</a></div>
@if($renewals->isEmpty())<p class="muted">No renewals due in the next 30 days.</p>@else<div class="tablewrap"><table><thead><tr><th>Policy</th><th>Customer</th><th>Insurer</th><th>Renewal date</th><th>Premium</th></tr></thead><tbody>@foreach($renewals as $p)<tr><td>{{ $p->policy_number }}</td><td>{{ $p->customer->name }}</td><td>{{ $p->insurer->name }}</td><td>{{ $p->renewal_date->format('d M Y') }}</td><td>₹{{ number_format((float)$p->premium_amount,2) }}</td></tr>@endforeach</tbody></table></div>@endif
</div>
<div class="card"><div class="head"><h2>Next follow-ups</h2><a href="{{ route('followups.index') }}">All follow-ups</a></div>
@if($upcomingFollowUps->isEmpty())<p class="muted">No pending follow-ups. Add a reminder when you need one.</p>@else<div class="tablewrap"><table><thead><tr><th>Task</th><th>Customer</th><th>Due</th><th>Status</th></tr></thead><tbody>@foreach($upcomingFollowUps as $f)<tr><td>{{ $f->title }}</td><td>{{ $f->customer?->name ?? '—' }}</td><td>{{ $f->due_at->format('d M Y, h:i A') }}</td><td>{{ $f->completed_at ? 'Done' : 'Pending' }}</td></tr>@endforeach</tbody></table></div>@endif
</div>
@endsection
@extends('layouts.app')
@section('title','Customer service requests')
@section('content')
<div class="head"><div><h1>Customer service requests</h1><p class="muted">Review and resolve requests submitted through the customer portal.</p></div><span class="badge">{{ $requests->total() }} requests</span></div>
<div class="card"><div class="tablewrap"><table><thead><tr><th>Customer</th><th>Request</th><th>Policy</th><th>Submitted</th><th>Update</th></tr></thead><tbody>
@forelse($requests as $r)<tr><td>{{ $r->customer_name }}</td><td><strong>{{ $r->subject }}</strong><br>{{ $r->description }}<br><small>{{ ucfirst(str_replace('_',' ',$r->request_type)) }}</small></td><td>{{ $r->policy_id ?: 'General' }}</td><td>{{ $r->created_at }}</td><td><form method="post" action="{{ route('service-requests.update',$r->id) }}">@csrf @method('put')<select name="status">@foreach(['open','in_progress','resolved','closed'] as $s)<option value="{{ $s }}" @selected($r->status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select><textarea name="resolution_notes" placeholder="Resolution notes">{{ $r->resolution_notes }}</textarea><button class="btn small">Update</button></form></td></tr>@empty<tr><td colspan="5">No service requests.</td></tr>@endforelse
</tbody></table></div>{{ $requests->links() }}</div>
@endsection
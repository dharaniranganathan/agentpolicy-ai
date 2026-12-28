@extends('layouts.app')
@section('title', 'Team access')
@section('content')
<div class="head"><div><h1>Team & access</h1><p class="muted">Add agency users, assign roles and deactivate access when someone leaves.</p></div><span class="badge">Agency: {{ auth()->user()->agency->name ?? 'Workspace' }}</span></div>
<div class="grid2">
<section class="card"><h2>Add team member</h2>
<form method="post" action="{{ route('team.store') }}">@csrf
<div class="field"><label>Name</label><input name="name" required maxlength="120" value="{{ old('name') }}"></div>
<div class="field"><label>Email</label><input type="email" name="email" required maxlength="190" value="{{ old('email') }}"></div>
<div class="field"><label>Temporary password (minimum 10 characters)</label><input type="password" name="password" required minlength="10"></div>
<div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required minlength="10"></div>
<div class="field"><label>Role</label><select name="role" required>@foreach($roles as $role)<option value="{{ $role }}">{{ ucfirst($role) }}</option>@endforeach</select></div>
<button class="btn" type="submit">Create team member</button></form></section>
<section class="card"><h2>Role permissions</h2><table><thead><tr><th>Role</th><th>Access summary</th></tr></thead><tbody>
<tr><td>Owner</td><td>All features, including team and financial controls.</td></tr>
<tr><td>Admin</td><td>Agency operations, master data and team administration; cannot assign owner/admin role.</td></tr>
<tr><td>Agent</td><td>Customers, policies, follow-ups, collections and assistant.</td></tr>
<tr><td>Accountant</td><td>Payments, commissions, cashbook and read-only policy/customer data.</td></tr>
<tr><td>Viewer</td><td>Read-only access to permitted agency records.</td></tr>
</tbody></table><p class="muted">Permissions are enforced on the server, not just by hiding menu items.</p></section>
</div>
<div class="card"><h2>Agency team</h2><div class="tablewrap"><table><thead><tr><th>Member</th><th>Email</th><th>Role</th><th>Status</th><th>Update access</th></tr></thead><tbody>
@foreach($members as $member)
<tr><td>{{ $member->name }} @if($member->id === auth()->id())<span class="badge">You</span>@endif</td><td>{{ $member->email }}</td><td>
@if($member->role === 'owner' || $member->id === auth()->id())<strong>{{ ucfirst($member->role) }}</strong>
@else
<form method="post" action="{{ route('team.update', $member) }}" class="actions">@csrf @method('put')
<select name="role">@foreach($roles as $role)<option value="{{ $role }}" @selected($member->role === $role)>{{ ucfirst($role) }}</option>@endforeach</select>
@endif
</td><td>{{ $member->is_active ? 'Active' : 'Inactive' }}</td><td>
@if($member->role !== 'owner' && $member->id !== auth()->id())
<select name="is_active"><option value="1" @selected($member->is_active)>Active</option><option value="0" @selected(!$member->is_active)>Inactive</option></select>
<button class="btn small" type="submit">Save</button></form>
@else — @endif
</td></tr>
@endforeach
</tbody></table></div>{{ $members->links() }}</div>
@endsection

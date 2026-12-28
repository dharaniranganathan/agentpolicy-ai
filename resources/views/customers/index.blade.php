@extends('layouts.app')
@section('title','Customers')
@section('content')
<div class="head"><div><h1>Customers</h1><p class="muted">Manage your agency's customer contacts.</p></div><a class="btn" href="{{ route('customers.create') }}">+ Add customer</a></div>
<div class="card"><form method="get" class="actions"><input style="max-width:330px" name="q" value="{{ request('q') }}" placeholder="Search name or phone"><button class="btn secondary">Search</button></form>
<div class="tablewrap"><table><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Policies</th><th>Actions</th></tr></thead><tbody>
@forelse($customers as $c)<tr><td><strong>{{ $c->name }}</strong></td><td>{{ $c->phone ?: '—' }}</td><td>{{ $c->email ?: '—' }}</td><td>{{ $c->policies()->count() }}</td><td><div class="actions"><a class="btn small secondary" href="{{ route('customers.edit',$c) }}">Edit</a><form method="post" action="{{ route('customers.destroy',$c) }}" onsubmit="return confirm('Delete this customer and their policy records?')">@csrf @method('DELETE')<button class="btn small danger">Delete</button></form></div></td></tr>@empty<tr><td colspan="5" class="muted">No customers yet.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $customers->links() }}</div></div>
@endsection
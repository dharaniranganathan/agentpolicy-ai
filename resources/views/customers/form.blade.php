@extends('layouts.app')
@section('title',$customer->exists ? 'Edit customer' : 'Add customer')
@section('content')
<div class="head"><div><h1>{{ $customer->exists ? 'Edit customer' : 'Add customer' }}</h1><p class="muted">Customer contact and profile information.</p></div><a href="{{ route('customers.index') }}">Back to customers</a></div>
<div class="card"><form method="post" enctype="multipart/form-data" action="{{ $customer->exists ? route('customers.update',$customer) : route('customers.store') }}">@csrf @if($customer->exists) @method('PUT') @endif
<div class="field"><label>Customer profile photo</label>
@if($customer->profile_image_path)<div style="margin:8px 0"><img src="{{ route('customers.avatar',$customer) }}" alt="Current customer profile" style="width:88px;height:88px;object-fit:cover;border-radius:50%"></div>@endif
<input type="file" name="profile_image" accept="image/jpeg,image/png,image/webp"><small class="muted">JPG, PNG or WEBP · Maximum 2 MB. Optional.</small></div>
<div class="grid2"><div class="field"><label>Full name *</label><input name="name" value="{{ old('name',$customer->name) }}" required maxlength="150"></div><div class="field"><label>Phone</label><input name="phone" value="{{ old('phone',$customer->phone) }}" maxlength="30"></div><div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$customer->email) }}"></div><div class="field"><label>Date of birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth',$customer->date_of_birth?->format('Y-m-d')) }}"></div></div>
@if(in_array(auth()->user()->role, ['owner','admin'], true))
<div class="field"><label>Assigned agent</label><select name="assigned_agent_id"><option value="">Unassigned</option>@foreach($agents as $agent)<option value="{{ $agent->id }}" @selected(old('assigned_agent_id',$customer->assigned_agent_id)==$agent->id)>{{ $agent->name }}</option>@endforeach</select><small class="muted">Agents can access only customers assigned to them.</small></div>
@endif
<div class="field"><label>Address</label><textarea name="address">{{ old('address',$customer->address) }}</textarea></div><div class="field"><label>Notes</label><textarea name="notes">{{ old('notes',$customer->notes) }}</textarea></div><button class="btn">Save customer</button>
</form></div>
@endsection

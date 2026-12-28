@extends('layouts.app')
@section('title',$insurer->exists ? 'Edit insurer' : 'Add insurer')
@section('content')
<div class="head"><h1>{{ $insurer->exists ? 'Edit insurer' : 'Add insurer' }}</h1><a href="{{ route('insurers.index') }}">Back to insurers</a></div>
<div class="card"><form method="post" action="{{ $insurer->exists ? route('insurers.update',$insurer) : route('insurers.store') }}">@csrf @if($insurer->exists) @method('PUT') @endif
<div class="field"><label>Insurer name *</label><input name="name" value="{{ old('name',$insurer->name) }}" required></div><div class="grid2"><div class="field"><label>Phone</label><input name="phone" value="{{ old('phone',$insurer->phone) }}"></div><div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email',$insurer->email) }}"></div></div><div class="field"><label>Website</label><input type="url" name="website" value="{{ old('website',$insurer->website) }}" placeholder="https://"></div><button class="btn">Save insurer</button>
</form></div>
@endsection
@extends('layouts.app')
@section('title','Create workspace')
@section('content')
<div class="card auth"><h1>Create your workspace</h1><p class="muted">Start managing customers, policies and renewals.</p>
<form method="post" action="{{ route('register.store') }}">@csrf
<div class="field"><label>Agency name</label><input name="agency_name" value="{{ old('agency_name') }}" required maxlength="150"></div>
<div class="field"><label>Your name</label><input name="name" value="{{ old('name') }}" required maxlength="120"></div>
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
<div class="field"><label>Password (minimum 10 characters)</label><input type="password" name="password" required minlength="10" autocomplete="new-password"></div>
<div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password"></div>
<button class="btn" type="submit">Create workspace</button>
</form><p class="muted">Already registered? <a href="{{ route('login') }}">Sign in</a></p></div>
@endsection
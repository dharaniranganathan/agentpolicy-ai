@extends('layouts.app')
@section('title','Sign in')
@section('content')
<div class="card auth"><h1>Welcome back</h1><p class="muted">Sign in to your insurance workspace.</p>
<form method="post" action="{{ route('login.store') }}">@csrf
<div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></div>
<div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div>
<label style="font-weight:400"><input style="width:auto" type="checkbox" name="remember" value="1"> Remember me</label>
<p><button class="btn" type="submit">Sign in</button></p>
</form><p class="muted">New to AgentPolicy? <a href="{{ route('register') }}">Create an agency account</a></p></div>
@endsection
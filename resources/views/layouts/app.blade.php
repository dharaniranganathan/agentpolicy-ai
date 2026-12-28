<!doctype html>
<html lang="{{ auth()->user()?->locale ?? 'en' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','AgentPolicy AI') · AgentPolicy AI</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>
<header class="top">
<a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">A</span>AgentPolicy <span style="color:#8fc2ff">AI</span></a>
@if(auth()->check())
<div class="nav-shell">
<nav class="nav" aria-label="Main navigation">
<a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
<a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
<a class="{{ request()->routeIs('policies.*') ? 'active' : '' }}" href="{{ route('policies.index') }}">{{ __('ui.policies') }}</a>
<a class="{{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">{{ __('ui.payments') }}</a>
<a class="{{ request()->routeIs('followups.*') ? 'active' : '' }}" href="{{ route('followups.index') }}">{{ __('ui.followups') }}</a>
<details>
<summary>More</summary>
<div class="more-menu">
<div class="menu-heading">Sales & service</div>
<a class="{{ request()->routeIs('claims.*') ? 'active' : '' }}" href="{{ route('claims.index') }}">Claims</a>
<a class="{{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}">Sales pipeline</a>
@if(auth()->user()->role !== 'accountant')
<a class="{{ request()->routeIs('messages.*') ? 'active' : '' }}" href="{{ route('messages.index') }}">Messages</a>
@endif
<a class="{{ request()->routeIs('service-requests.*') ? 'active' : '' }}" href="{{ route('service-requests.index') }}">Service requests</a>
<div class="menu-heading">Finance</div>
<a class="{{ request()->routeIs('commissions.*') ? 'active' : '' }}" href="{{ route('commissions.index') }}">Commissions</a>
<a class="{{ request()->routeIs('accounting.*') ? 'active' : '' }}" href="{{ route('accounting.index') }}">Accounting</a>
@if(in_array(auth()->user()->role, ['owner','admin','accountant']))
<a class="{{ request()->routeIs('commission-payouts.*') ? 'active' : '' }}" href="{{ route('commission-payouts.index') }}">Agent payouts</a>
@endif
<div class="menu-heading">Manage</div>
<a class="{{ request()->routeIs('insurers.*') ? 'active' : '' }}" href="{{ route('insurers.index') }}">{{ __('ui.insurers') }}</a>
<a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">{{ __('ui.products') }}</a>
<a class="{{ request()->routeIs('master-data.*') ? 'active' : '' }}" href="{{ route('master-data.index') }}">Master data</a>
@if(in_array(auth()->user()->role, ['owner','admin']))
<a class="{{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}">Team & access</a>
@endif
<div class="menu-heading">Intelligence</div>
<a class="{{ request()->routeIs('insights.*') ? 'active' : '' }}" href="{{ route('insights.index') }}">Business insights</a>
@if(in_array(auth()->user()->role, ['owner','admin','agent']))
<a class="{{ request()->routeIs('voice-notes.*') ? 'active' : '' }}" href="{{ route('voice-notes.index') }}">AI Voice-to-CRM</a>
@endif
<a class="{{ request()->routeIs('assistant.*') ? 'active' : '' }}" href="{{ route('assistant.index') }}">AI Assistant</a>
<a class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">Notifications <span class="badge">{{ auth()->user()->unreadNotifications()->count() }}</span></a>
</div>
</details>
</nav>
<div class="nav account">
<form method="post" action="{{ route('locale.update', auth()->user()->locale === 'ta' ? 'en' : 'ta') }}">@csrf<button type="submit">{{ auth()->user()->locale === 'ta' ? 'EN' : 'தமிழ்' }}</button></form>
<form method="post" action="{{ route('logout') }}">@csrf<button type="submit">{{ __('ui.sign_out') }}</button></form>
</div>
<details class="mobile-menu">
<summary>Menu</summary>
<div class="mobile-panel">
<a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
<a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
<a class="{{ request()->routeIs('policies.*') ? 'active' : '' }}" href="{{ route('policies.index') }}">{{ __('ui.policies') }}</a>
<a class="{{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">{{ __('ui.payments') }}</a>
<a class="{{ request()->routeIs('followups.*') ? 'active' : '' }}" href="{{ route('followups.index') }}">{{ __('ui.followups') }}</a>
<a class="{{ request()->routeIs('claims.*') ? 'active' : '' }}" href="{{ route('claims.index') }}">Claims</a>
<a class="{{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}">Sales pipeline</a>
@if(auth()->user()->role !== 'accountant')
<a class="{{ request()->routeIs('messages.*') ? 'active' : '' }}" href="{{ route('messages.index') }}">Messages</a>
@endif
<a class="{{ request()->routeIs('service-requests.*') ? 'active' : '' }}" href="{{ route('service-requests.index') }}">Service requests</a>
<a class="{{ request()->routeIs('commissions.*') ? 'active' : '' }}" href="{{ route('commissions.index') }}">Commissions</a>
<a class="{{ request()->routeIs('accounting.*') ? 'active' : '' }}" href="{{ route('accounting.index') }}">Accounting</a>
@if(in_array(auth()->user()->role, ['owner','admin','accountant']))
<a class="{{ request()->routeIs('commission-payouts.*') ? 'active' : '' }}" href="{{ route('commission-payouts.index') }}">Agent payouts</a>
@endif
<a class="{{ request()->routeIs('insurers.*') ? 'active' : '' }}" href="{{ route('insurers.index') }}">{{ __('ui.insurers') }}</a>
<a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">{{ __('ui.products') }}</a>
<a class="{{ request()->routeIs('master-data.*') ? 'active' : '' }}" href="{{ route('master-data.index') }}">Master data</a>
@if(in_array(auth()->user()->role, ['owner','admin']))
<a class="{{ request()->routeIs('team.*') ? 'active' : '' }}" href="{{ route('team.index') }}">Team & access</a>
@endif
<a class="{{ request()->routeIs('insights.*') ? 'active' : '' }}" href="{{ route('insights.index') }}">Business insights</a>
@if(in_array(auth()->user()->role, ['owner','admin','agent']))
<a class="{{ request()->routeIs('voice-notes.*') ? 'active' : '' }}" href="{{ route('voice-notes.index') }}">AI Voice-to-CRM</a>
@endif
<a class="{{ request()->routeIs('assistant.*') ? 'active' : '' }}" href="{{ route('assistant.index') }}">AI Assistant</a>
<a class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">Notifications <span class="badge">{{ auth()->user()->unreadNotifications()->count() }} unread</span></a>
<form method="post" action="{{ route('locale.update', auth()->user()->locale === 'ta' ? 'en' : 'ta') }}">@csrf<button type="submit">{{ auth()->user()->locale === 'ta' ? 'Switch to English' : 'தமிழ்' }}</button></form>
<form method="post" action="{{ route('logout') }}">@csrf<button type="submit">{{ __('ui.sign_out') }}</button></form>
</div>
</details>
</div>
@endif
</header>
<main class="wrap">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert errors"><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
</body></html>

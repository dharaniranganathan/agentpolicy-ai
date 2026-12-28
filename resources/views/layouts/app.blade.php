<!doctype html>
<html lang="{{ auth()->user()?->locale ?? 'en' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','AgentPolicy AI') · AgentPolicy AI</title>
<style>
:root{font-family:Inter,system-ui,-apple-system,Segoe UI,sans-serif;color:#172033;background:#f5f7fb}*{box-sizing:border-box}body{margin:0}
.top{position:sticky;top:0;z-index:30;background:#14243b;color:#fff;padding:0 max(3%,calc((100% - 1440px)/2));display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:64px;box-shadow:0 4px 16px #101e3420}
.brand{font-weight:850;font-size:19px;letter-spacing:-.5px;color:#fff;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;gap:2px;flex-shrink:0}.brand-mark{width:29px;height:29px;display:inline-grid;place-items:center;border-radius:9px;background:#2d67b7;color:#fff;font-size:15px;margin-right:8px}
.nav-shell{display:flex;align-items:center;gap:10px;min-width:0}.nav{display:flex;gap:3px;align-items:center;white-space:nowrap}.nav a,.nav summary{color:#dce7f5;text-decoration:none;font-size:12px;font-weight:650;padding:9px 11px;border-radius:8px;cursor:pointer;list-style:none}.nav a:hover,.nav a.active,.nav summary:hover,.nav details[open]>summary{color:#fff;background:#ffffff1c}.nav a.active{box-shadow:inset 0 -2px #8fc2ff}.nav summary::-webkit-details-marker{display:none}.nav summary:after{content:'⌄';padding-left:6px;color:#9fc8ff}
.nav details{position:relative}.more-menu{position:absolute;right:0;top:calc(100% + 13px);width:340px;padding:13px;background:#fff;color:#172033;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 18px 45px #101e3433;display:grid;grid-template-columns:1fr 1fr;gap:5px}.more-menu a{display:block;color:#33445e;padding:10px;border-radius:8px;font-size:12px}.more-menu a:hover,.more-menu a.active{background:#edf3ff;color:#2459a5;box-shadow:none}.menu-heading{grid-column:1/-1;color:#8492a6;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;padding:7px 9px 2px}
.nav .account{display:flex;align-items:center;gap:6px;border-left:1px solid #ffffff25;padding-left:10px}.nav form{display:inline-flex;margin:0}.nav button{background:#ffffff0d;color:#fff;border:1px solid #60718a;padding:8px 10px;border-radius:8px;font:inherit;font-size:11px;font-weight:700;white-space:nowrap;cursor:pointer}.nav button:hover{background:#ffffff20}
.nav .badge,.mobile-panel .badge{background:#e6efff;color:#1e4c91;border-radius:20px;padding:2px 6px;font-size:10px;margin-left:3px}
.mobile-menu{display:none;position:relative}.mobile-menu summary{list-style:none;cursor:pointer;border:1px solid #60718a;border-radius:9px;padding:8px 11px;color:#fff;font-size:12px;font-weight:700;white-space:nowrap}.mobile-menu summary::-webkit-details-marker{display:none}.mobile-menu summary:after{content:' ▾';color:#9fc8ff}.mobile-panel{position:absolute;right:0;top:calc(100% + 12px);width:min(350px,calc(100vw - 24px));max-height:calc(100vh - 90px);overflow:auto;background:#fff;color:#172033;border:1px solid #e2e8f0;border-radius:14px;padding:9px;box-shadow:0 18px 45px #101e3433}.mobile-panel a{display:flex;align-items:center;justify-content:space-between;padding:11px;border-radius:8px;text-decoration:none;color:#24364f;font-size:13px;font-weight:650}.mobile-panel a:hover,.mobile-panel a.active{background:#edf3ff;color:#2459a5}.mobile-panel form{margin:5px 0 0}.mobile-panel button{width:100%;text-align:left;background:#f3f6fa;border:0;border-radius:8px;padding:11px;color:#24364f;font:inherit;font-weight:650}
.wrap{max-width:1400px;margin:26px auto;padding:0 22px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}h1{font-size:27px;margin:0 0 5px}h2{font-size:18px}.muted{color:#64748b}.card{background:#fff;border:1px solid #e5eaf1;border-radius:14px;padding:18px;margin-bottom:18px;box-shadow:0 3px 12px #17203308}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}.stat strong{font-size:30px;display:block}.btn{display:inline-block;background:#2257a5;color:white;text-decoration:none;border:0;border-radius:9px;padding:10px 14px;font-weight:650;cursor:pointer}.btn.secondary{background:#eaf0f8;color:#234}.btn.danger{background:#b42318}.btn.small{padding:6px 9px;font-size:12px}.field{margin-bottom:14px}label{display:block;font-size:13px;font-weight:700;margin-bottom:6px}input,select,textarea{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}textarea{min-height:90px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid #edf0f4;font-size:14px}th{color:#64748b;font-size:12px;text-transform:uppercase}.tablewrap{overflow:auto}.alert{padding:12px;border-radius:9px;background:#e9f8ef;color:#17643a;margin-bottom:16px}.errors{background:#fff0ef;color:#9d241c}.actions{display:flex;gap:7px;align-items:center;flex-wrap:wrap}.actions form{display:inline}.grid2{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}.auth{max-width:480px;margin:7vh auto}.pagination{margin-top:15px}.pagination a,.pagination span{padding:7px}.badge{background:#edf2fa;border-radius:20px;padding:4px 9px;font-size:12px}.right{margin-left:auto}
@media(max-width:1180px){.top{padding:0 18px}.nav{display:none}.mobile-menu{display:block}.nav-shell{margin-left:auto}}
@media(max-width:600px){.top{padding:0 13px;min-height:58px}.brand{font-size:17px}.brand-mark{width:27px;height:27px}.wrap{margin:17px auto;padding:0 14px}h1{font-size:23px}}
</style>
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

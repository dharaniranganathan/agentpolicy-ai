<!doctype html>
<html lang="{{ auth()->user()?->locale ?? 'en' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','AgentPolicy AI') · AgentPolicy AI</title>
<style>
:root{font-family:Inter,system-ui,-apple-system,Segoe UI,sans-serif;color:#172033;background:#f5f7fb}*{box-sizing:border-box}body{margin:0}.top{background:#14243b;color:#fff;padding:14px 4%;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}.brand{font-weight:800;font-size:19px;color:#fff;text-decoration:none}.nav{display:flex;gap:14px;flex-wrap:wrap;align-items:center}.nav a{color:#dce7f5;text-decoration:none;font-size:14px}.nav form{display:inline}.nav button{background:transparent;color:#fff;border:1px solid #60718a;padding:7px 10px;border-radius:8px}.wrap{max-width:1150px;margin:28px auto;padding:0 18px}.head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}h1{font-size:27px;margin:0 0 5px}h2{font-size:18px}.muted{color:#64748b}.card{background:#fff;border:1px solid #e5eaf1;border-radius:14px;padding:18px;margin-bottom:18px;box-shadow:0 3px 12px #17203308}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}.stat strong{font-size:30px;display:block}.btn{display:inline-block;background:#2257a5;color:white;text-decoration:none;border:0;border-radius:9px;padding:10px 14px;font-weight:650;cursor:pointer}.btn.secondary{background:#eaf0f8;color:#234}.btn.danger{background:#b42318}.btn.small{padding:6px 9px;font-size:12px}.field{margin-bottom:14px}label{display:block;font-size:13px;font-weight:700;margin-bottom:6px}input,select,textarea{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}textarea{min-height:90px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid #edf0f4;font-size:14px}th{color:#64748b;font-size:12px;text-transform:uppercase}.tablewrap{overflow:auto}.alert{padding:12px;border-radius:9px;background:#e9f8ef;color:#17643a;margin-bottom:16px}.errors{background:#fff0ef;color:#9d241c}.actions{display:flex;gap:7px;align-items:center;flex-wrap:wrap}.actions form{display:inline}.grid2{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}.auth{max-width:480px;margin:7vh auto}.pagination{margin-top:15px}.pagination a,.pagination span{padding:7px}.badge{background:#edf2fa;border-radius:20px;padding:4px 9px;font-size:12px}.right{margin-left:auto}@media(max-width:600px){.wrap{margin:18px auto}.top{padding:13px 16px}h1{font-size:23px}th,td{padding:10px 7px}}
</style>
</head>
<body>
<header class="top">
<a class="brand" href="{{ route('dashboard') }}">AgentPolicy <span style="color:#8fc2ff">AI</span></a>
@if(auth()->check())
<nav class="nav">
<a href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a><a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a><a href="{{ route('policies.index') }}">{{ __('ui.policies') }}</a><a href="{{ route('payments.index') }}">{{ __('ui.payments') }}</a><a href="{{ route('commissions.index') }}">Commissions</a><a href="{{ route('accounting.index') }}">Accounting</a><a href="{{ route('insurers.index') }}">{{ __('ui.insurers') }}</a><a href="{{ route('products.index') }}">{{ __('ui.products') }}</a><a href="{{ route('followups.index') }}">{{ __('ui.followups') }}</a>
<a href="{{ route('notifications.index') }}">Notifications <span class="badge">{{ auth()->user()->unreadNotifications()->count() }}</span></a>
<form method="post" action="{{ route('locale.update', auth()->user()->locale === 'ta' ? 'en' : 'ta') }}">@csrf<button type="submit">{{ auth()->user()->locale === 'ta' ? 'English' : 'தமிழ்' }}</button></form>
<form method="post" action="{{ route('logout') }}">@csrf<button type="submit">{{ __('ui.sign_out') }}</button></form>
</nav>
@endif
</header>
<main class="wrap">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert errors"><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
</body></html>
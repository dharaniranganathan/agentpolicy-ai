@extends('layouts.app')
@section('title','WhatsApp & SMS')
@section('content')
<div class="head"><div><h1>WhatsApp & SMS</h1><p class="muted">Send customer-approved service messages with a delivery audit trail.</p></div><span class="badge">Consent required</span></div>
@if(in_array(auth()->user()->role,['owner','admin','agent']))
<div class="card"><h2>Send message</h2><p class="muted">Configure Meta WhatsApp Cloud API or Twilio SMS credentials in the server environment. No messages are sent until a provider is configured.</p><form method="post" action="{{ route('messages.store') }}">@csrf<div class="grid2">
<div class="field"><label>Customer</label><select name="customer_id" required><option value="">Choose</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }} · {{ $c->phone }}</option>@endforeach</select></div>
<div class="field"><label>Channel</label><select name="channel"><option value="whatsapp">WhatsApp</option><option value="sms">SMS</option></select></div>
<div class="field"><label>Recipient (+country code)</label><input name="recipient" placeholder="+919876543210" required></div><div class="field"><label>Purpose</label><select name="purpose">@foreach(['renewal','payment','claim','custom'] as $v)<option value="{{ $v }}">{{ ucfirst($v) }}</option>@endforeach</select></div></div>
<div class="field"><label>Message</label><textarea name="body" maxlength="1500" required></textarea></div>
<label style="display:flex;gap:8px;align-items:flex-start;font-weight:500"><input type="checkbox" name="consent_confirmed" value="1" required style="width:auto"> I confirm the customer has consented to receive messages on this channel.</label><p><button class="btn">Send message</button></p></form></div>
@endif
<div class="card"><h2>Message history</h2><div class="tablewrap"><table><thead><tr><th>Date</th><th>Customer</th><th>Channel</th><th>Recipient</th><th>Message</th><th>Status</th></tr></thead><tbody>@forelse($messages as $m)<tr><td>{{ $m->created_at }}</td><td>{{ $m->customer_id }}</td><td>{{ strtoupper($m->channel) }}</td><td>{{ $m->recipient }}</td><td>{{ $m->body }}</td><td>{{ ucfirst($m->status) }}<br><small>{{ $m->error_message }}</small></td></tr>@empty<tr><td colspan="6">No messages recorded.</td></tr>@endforelse</tbody></table></div>{{ $messages->links() }}</div>
@endsection
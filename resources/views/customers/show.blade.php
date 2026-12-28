@extends('layouts.app')
@section('title', $customer->name)
@section('content')
<div class="head">
    <div><h1>Customer profile</h1><p class="muted">Customer details, policies and securely stored documents.</p></div>
    <div class="actions"><a class="btn secondary" href="{{ route('customers.edit', $customer) }}">Edit customer</a><a href="{{ route('customers.index') }}">Back to customers</a></div>
</div>

<div class="card" style="margin-bottom:18px">
    <div class="actions" style="align-items:center;gap:18px">
        @if($customer->profile_image_path)
            <img src="{{ route('customers.avatar', $customer) }}" alt="Customer profile" style="width:92px;height:92px;border-radius:50%;object-fit:cover;border:3px solid #e5eaf2">
        @else
            <div style="width:92px;height:92px;border-radius:50%;background:#eaf0fb;color:#24477d;display:grid;place-items:center;font-size:30px;font-weight:700">{{ strtoupper(substr($customer->name,0,1)) }}</div>
        @endif
        <div><h2 style="margin:0">{{ $customer->name }}</h2><p class="muted">{{ $customer->phone ?: 'No phone number' }} · {{ $customer->email ?: 'No email' }}</p><p class="muted">Customer since {{ $customer->created_at->format('d M Y') }}</p></div>
    </div>
    <p class="muted">Assigned agent: <strong>{{ $customer->assignedAgent?->name ?: 'Unassigned' }}</strong></p>
    <div class="grid2" style="margin-top:20px">
        <div><strong>Date of birth</strong><p>{{ $customer->date_of_birth?->format('d M Y') ?: '—' }}</p></div>
        <div><strong>Address</strong><p>{{ $customer->address ?: '—' }}</p></div>
    </div>
    @if($customer->notes)<div><strong>Notes</strong><p>{{ $customer->notes }}</p></div>@endif
</div>

@if(session('policy_extraction'))
<div class="card" style="margin-bottom:18px;border:1px solid #8bb5ee">
    <h2>AI-extracted policy fields</h2>
    <p class="muted">Source: {{ session('policy_extraction_document') }}. Review every value against the original document. Nothing has been saved as a policy yet.</p>
    <div class="tablewrap"><table><tbody>
    @foreach(session('policy_extraction') as $field => $value)
        <tr><th>{{ ucwords(str_replace('_',' ',$field)) }}</th><td>{{ is_array($value) ? implode('; ', $value) : ($value === null || $value === '' ? 'Not found' : $value) }}</td></tr>
    @endforeach
    </tbody></table></div>
</div>
@endif

<div class="card" style="margin-bottom:18px">
    <h2>Customer self-service portal</h2>
    <p class="muted">Create or reset this customer's separate portal login. Share the temporary password securely outside the app.</p>
    @if(in_array(auth()->user()->role, ['owner','admin','agent']))
    <form method="post" action="{{ route('customers.portal-account', $customer) }}">@csrf
        <div class="grid2">
            <div class="field"><label>Portal email</label><input type="email" name="email" value="{{ old('email', $customer->email) }}" required maxlength="190"></div>
            <div class="field"><label>Temporary password (12+ characters)</label><input type="password" name="password" required minlength="12"></div>
            <div class="field"><label>Confirm password</label><input type="password" name="password_confirmation" required minlength="12"></div>
        </div>
        <button class="btn">Create / reset portal access</button>
        <a href="{{ route('portal.login') }}" style="margin-left:10px">Customer portal login</a>
    </form>
    @endif
</div>

<div class="card" style="margin-bottom:18px">
    <h2>Insurance policies</h2>
    <div class="tablewrap"><table><thead><tr><th>Policy number</th><th>Insurer</th><th>Premium</th><th>Renewal</th><th>Status</th></tr></thead><tbody>
    @forelse($customer->policies as $policy)
        <tr><td>{{ $policy->policy_number }}</td><td>{{ $policy->insurer?->name ?: '—' }}</td><td>₹{{ number_format((float)$policy->premium_amount,2) }}</td><td>{{ $policy->renewal_date?->format('d M Y') ?: '—' }}</td><td>{{ ucfirst($policy->status) }}</td></tr>
    @empty<tr><td colspan="5" class="muted">No policies linked to this customer.</td></tr>@endforelse
    </tbody></table></div>
</div>

<div class="card" style="margin-bottom:18px">
    <h2>Upload insurance / customer document</h2>
    <p class="muted">PDF, JPG, PNG, WEBP, DOC or DOCX · Maximum 10 MB. Files are private and only available to your agency.</p>
    <form method="post" enctype="multipart/form-data" action="{{ route('customers.documents.store', $customer) }}">
        @csrf
        <div class="grid2">
            <div class="field"><label>Document title *</label><input name="title" required maxlength="150" placeholder="e.g. Health policy schedule"></div>
            <div class="field"><label>Document type *</label><select name="category" required><option value="policy">Insurance policy</option><option value="kyc">KYC document</option><option value="premium_receipt">Premium receipt</option><option value="proposal">Proposal form</option><option value="renewal">Renewal notice</option><option value="claim">Claim document</option><option value="other">Other</option></select></div>
            <div class="field"><label>Link to policy (optional)</label><select name="policy_id"><option value="">Customer-level document</option>@foreach($customer->policies as $policy)<option value="{{ $policy->id }}">{{ $policy->policy_number }}</option>@endforeach</select></div>
            <div class="field"><label>Choose file *</label><input type="file" name="document" required accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"></div>
        </div>
        <button class="btn">Upload document</button>
    </form>
</div>

<div class="card">
    <h2>Documents ({{ $customer->documents->count() }})</h2>
    <div class="tablewrap"><table><thead><tr><th>Document</th><th>Type</th><th>Policy</th><th>Uploaded</th><th>Size</th><th>Actions</th></tr></thead><tbody>
    @forelse($customer->documents as $document)
        <tr><td><strong>{{ $document->title }}</strong><div class="muted">{{ $document->original_name }}</div></td><td>{{ ucwords(str_replace('_',' ',$document->category)) }}</td><td>{{ $document->policy?->policy_number ?: '—' }}</td><td>{{ $document->created_at->format('d M Y') }}</td><td>{{ number_format($document->file_size / 1024, 0) }} KB</td><td><div class="actions"><a class="btn small secondary" href="{{ route('customers.documents.download', [$customer,$document]) }}">Download</a>
@if(in_array($document->category, ['policy','renewal','proposal'], true) && in_array($document->mime_type, ['application/pdf','image/jpeg','image/png','image/webp'], true))
<form method="post" action="{{ route('customers.documents.extract', [$customer,$document]) }}" style="max-width:260px">@csrf
<label style="font-size:11px;font-weight:500"><input type="checkbox" name="ai_consent" value="1" required style="width:auto"> I consent to sending this document to the configured AI provider for extraction.</label>
<button class="btn small" type="submit">AI extract</button></form>
@endif
<form method="post" action="{{ route('customers.documents.destroy', [$customer,$document]) }}" onsubmit="return confirm('Delete this document?')">@csrf @method('DELETE')<button class="btn small danger">Delete</button></form></div></td></tr>
    @empty<tr><td colspan="6" class="muted">No documents uploaded yet.</td></tr>@endforelse
    </tbody></table></div>
</div>

<div class="card">
    <h2>Customer activity timeline</h2>
    @forelse($activities as $activity)
        <div style="padding:12px 0;border-bottom:1px solid #edf0f4">
            <strong>{{ ucwords(str_replace('_', ' ', $activity->event)) }}</strong>
            <div class="muted" style="font-size:12px">{{ $activity->created_at?->format('d M Y, h:i A') }} · {{ $activity->user?->name ?: 'System' }}</div>
            <p style="white-space:pre-wrap;margin:8px 0 0">{{ $activity->description }}</p>
        </div>
    @empty
        <p class="muted">No activity recorded for this customer yet.</p>
    @endforelse
</div>
@endsection

@extends('layouts.app')

@section('title', 'AI Insurance Assistant')

@section('content')
<div class="head">
    <div>
        <h1>{{ auth()->user()->locale === 'ta' ? 'AI காப்பீட்டு உதவியாளர்' : 'AI Insurance Assistant' }}</h1>
        <p class="muted">{{ auth()->user()->locale === 'ta' ? 'உங்கள் நிறுவனத்தின் மொத்த வணிகத் தரவைப் பயன்படுத்தி கேள்விகள் கேளுங்கள்.' : 'Ask questions about your agency operations using aggregate CRM figures.' }}</p>
    </div>
    <span class="badge">AI · {{ config('agentpolicy.ai_enabled') && filled(config('agentpolicy.ai_api_key')) ? 'Configured' : 'Not configured' }}</span>
</div>

<div class="card">
    <h2>{{ auth()->user()->locale === 'ta' ? 'என்ன கேட்கலாம்?' : 'What can I help with?' }}</h2>
    <div class="grid2">
        <div><strong>Renewals</strong><p class="muted">How many active policies need renewal in the next 30 days?</p></div>
        <div><strong>Commissions</strong><p class="muted">Explain my outstanding commission balance.</p></div>
        <div><strong>Collections</strong><p class="muted">Summarize this month's premium collections.</p></div>
        <div><strong>Follow-ups</strong><p class="muted">What should I prioritize in my follow-up workload?</p></div>
    </div>
</div>

<div class="card">
    <form method="post" action="{{ route('assistant.ask') }}">
        @csrf
        <div class="field">
            <label for="question">{{ auth()->user()->locale === 'ta' ? 'உங்கள் கேள்வி' : 'Your question' }}</label>
            <textarea id="question" name="question" maxlength="1000" required placeholder="Example: What should I focus on this week?">{{ old('question') }}</textarea>
            <p class="muted">Do not enter customer names, phone numbers, policy numbers or other personal information.</p>
            <p class="muted">When you ask a question, the question and agency-level aggregate figures are sent to the AI provider configured by your administrator. CRM customer records and policy identifiers are not automatically shared.</p>
            <label style="display:flex;gap:9px;align-items:flex-start;font-weight:500"><input style="width:auto;margin-top:3px" type="checkbox" name="ai_consent" value="1" required> I understand and agree to send my question and aggregate business figures to the configured AI provider.</label>
        </div>
        <button class="btn" type="submit">{{ auth()->user()->locale === 'ta' ? 'கேள்வி கேள்' : 'Ask AgentPolicy AI' }}</button>
    </form>
</div>

@if(session('assistant_answer'))
    <div class="card">
        <p class="muted">YOUR QUESTION</p>
        <p>{{ session('assistant_question') }}</p>
        <h2>AgentPolicy AI</h2>
        <div style="white-space:pre-wrap;line-height:1.7">{{ session('assistant_answer') }}</div>
        <p class="muted" style="margin-top:16px">AI-generated guidance may be inaccurate. Verify all figures in your CRM before acting.</p>
    </div>
@endif
@endsection

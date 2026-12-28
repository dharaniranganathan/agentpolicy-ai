@if(session('ai_summary'))
<div class="card"><h2>AI-assisted policy summary</h2><p>{{ session('ai_summary') }}</p><p class="muted">AI-generated explanation only. Verify all terms against the official policy document and insurer. This is not a coverage decision or financial advice.</p></div>
@endif
@extends('layouts.app')
@section('title', 'AI Voice-to-CRM')
@push('styles')
<style>
.voice-page{max-width:900px;margin:0 auto}.voice-hero{background:linear-gradient(130deg,#14243b,#24549a);color:#fff;border-radius:18px;padding:24px;margin-bottom:18px}.voice-hero h1{font-size:clamp(24px,4vw,32px);margin:0 0 7px}.voice-hero p{margin:0;color:#dce8f8;font-size:14px}.voice-card{background:#fff;border:1px solid #e5eaf1;border-radius:16px;padding:20px;margin-bottom:16px;box-shadow:0 4px 18px #17203308}.voice-controls{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.voice-btn{border:0;border-radius:10px;padding:12px 16px;font-weight:750;cursor:pointer}.voice-btn.primary{background:#245db7;color:white}.voice-btn.secondary{background:#edf2f8;color:#25364f}.voice-btn:disabled{opacity:.5;cursor:not-allowed}.voice-status{font-size:13px;color:#526176}.voice-status.live{color:#b42318;font-weight:750}.voice-field{margin:15px 0}.voice-field label{display:block;font-size:13px;font-weight:750;margin-bottom:7px}.voice-field textarea,.voice-field input,.voice-field select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:9px;font:inherit}.voice-field textarea{min-height:150px;resize:vertical}.voice-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.voice-hint{font-size:12px;color:#64748b;margin-top:7px}.voice-submit{background:#176b4b;color:white;border:0;border-radius:10px;padding:12px 18px;font-weight:750;cursor:pointer}@media(max-width:620px){.voice-hero{padding:19px}.voice-card{padding:15px}.voice-grid{grid-template-columns:1fr}.voice-controls>*{flex:1}.voice-btn{min-width:130px}}
</style>
@endpush
@section('content')
<div class="voice-page">
    <section class="voice-hero">
        <div style="font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#a9c9ff;margin-bottom:9px">Agent productivity</div>
        <h1>AI Voice-to-CRM</h1>
        <p>Speak naturally in Tamil or English. Review the transcript, link it to a customer and save the activity with an optional follow-up.</p>
    </section>

    <form method="post" action="{{ route('voice-notes.store') }}" class="voice-card" id="voice-note-form">
        @csrf
        <div class="voice-field">
            <label for="voice-customer">Customer *</label>
            <select id="voice-customer" name="customer_id" required>
                <option value="">Select customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}{{ $customer->phone ? ' — '.$customer->phone : '' }}</option>
                @endforeach
            </select>
        </div>

        <div class="voice-field">
            <label for="voice-language">Speech language</label>
            <select id="voice-language">
                <option value="ta-IN">தமிழ் (Tamil)</option>
                <option value="en-IN" selected>English (India)</option>
            </select>
        </div>

        <div class="voice-controls">
            <button type="button" class="voice-btn primary" id="voice-start">🎙 Start speaking</button>
            <button type="button" class="voice-btn secondary" id="voice-stop" disabled>Stop</button>
            <span class="voice-status" id="voice-status" role="status" aria-live="polite">Ready. You can also type your note below.</span>
        </div>
        <div class="voice-field">
            <label for="voice-transcript">Transcript / meeting notes *</label>
            <textarea id="voice-transcript" name="transcript" minlength="3" maxlength="5000" required placeholder="Example: Met Ravi today. Discussed family health insurance with ₹10 lakh cover. Call next Monday.">{{ old('transcript') }}</textarea>
            <div class="voice-hint">Speech recognition runs in your browser. Check and correct the transcript before saving. Audio is not uploaded or stored by this feature.</div>
        </div>
        <div class="voice-field">
            <label for="voice-summary">Short activity summary (optional)</label>
            <input id="voice-summary" name="summary" maxlength="500" value="{{ old('summary') }}" placeholder="e.g. Discussed family health insurance">
        </div>
        <div class="voice-grid">
            <div class="voice-field">
                <label for="follow-up-title">Follow-up task (optional)</label>
                <input id="follow-up-title" name="follow_up_title" maxlength="180" value="{{ old('follow_up_title') }}" placeholder="e.g. Call Ravi about health plan">
            </div>
            <div class="voice-field">
                <label for="follow-up-due">Follow-up date (optional)</label>
                <input id="follow-up-due" type="date" name="follow_up_due_at" min="{{ now()->toDateString() }}" value="{{ old('follow_up_due_at') }}">
            </div>
        </div>
        <div class="voice-hint">Nothing is saved automatically. Confirm the customer, transcript and follow-up details before submitting.</div>
        <div style="display:flex;justify-content:flex-end;margin-top:18px">
            <button class="voice-submit" type="submit">Confirm & save to CRM</button>
        </div>
    </form>
</div>
<script>
(() => {
    const start = document.getElementById('voice-start');
    const stop = document.getElementById('voice-stop');
    const status = document.getElementById('voice-status');
    const transcript = document.getElementById('voice-transcript');
    const language = document.getElementById('voice-language');
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        start.disabled = true;
        status.textContent = 'Speech recognition is not supported in this browser. You can type or paste the notes manually.';
        return;
    }
    let recognition;
    let finalText = '';
    start.addEventListener('click', () => {
        recognition = new SpeechRecognition();
        recognition.lang = language.value;
        recognition.continuous = true;
        recognition.interimResults = true;
        finalText = transcript.value ? transcript.value.trim() + ' ' : '';
        recognition.onstart = () => {
            start.disabled = true;
            stop.disabled = false;
            status.textContent = 'Listening… speak clearly.';
            status.classList.add('live');
        };
        recognition.onresult = event => {
            let interim = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                const text = event.results[i][0].transcript;
                if (event.results[i].isFinal) finalText += text + ' ';
                else interim += text;
            }
            transcript.value = (finalText + interim).trim();
        };
        recognition.onerror = event => {
            status.textContent = 'Microphone error: ' + event.error + '. You can type the note instead.';
        };
        recognition.onend = () => {
            start.disabled = false;
            stop.disabled = true;
            status.textContent = 'Recording stopped. Review your transcript before saving.';
            status.classList.remove('live');
        };
        recognition.start();
    });
    stop.addEventListener('click', () => recognition && recognition.stop());
})();
</script>
@endsection

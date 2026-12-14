@extends('errors.layout')

@section('code', '429')
@section('tone', 'amber')
@section('badge', 'BOOKINGHAI TRAFFIC GUARD')
@section('code_label', 'RATE LIMIT PROTECTION')
@section('title', 'A Moment of Calm — Too Many Rapid Requests')
@section('message', 'To protect live 30-minute suite and pod inventory locks for all guests, we briefly paused rapid requests from your browser.')

@section('extra_widget')
    <div style="display: inline-flex; align-items: center; gap: 0.65rem; padding: 0.65rem 1.1rem; border-radius: 1rem; background: rgba(255, 153, 0, 0.12); border: 1px solid rgba(255, 153, 0, 0.35); font-size: 0.82rem; color: #fde68a;">
        <span>&#9201;</span>
        <span>Ready to retry in <strong id="bh-retry-timer" style="font-family: 'JetBrains Mono', monospace;">15</strong> seconds</span>
    </div>
@endsection

@section('actions')
    <button type="button" id="bh-retry-btn" onclick="window.location.reload()" class="bh-btn-gold">
        <span>Retry Page</span>
        <span aria-hidden="true">&#8635;</span>
    </button>
    <a href="{{ url('/') }}" class="bh-btn-glass">
        <span>Return Home</span>
    </a>
@endsection

@section('scripts')
    <script>
        (function () {
            let sec = 15;
            const el = document.getElementById('bh-retry-timer');
            const timer = setInterval(function () {
                sec = Math.max(0, sec - 1);
                if (el) el.textContent = String(sec);
                if (sec === 0) clearInterval(timer);
            }, 1000);
        })();
    </script>
@endsection
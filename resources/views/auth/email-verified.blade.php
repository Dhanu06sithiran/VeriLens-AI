@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; padding: 60px 20px 80px;">
    <div style="width: 100%; max-width: 520px;">

        {{-- ── Step Indicator ─────────────────────────────────────────── --}}
        <div style="display: flex; align-items: center; justify-content: center; gap: 0; margin-bottom: 40px;">
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(34,197,94,0.15); border: 2px solid #22c55e; color: #22c55e; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">✓</div>
                <span style="font-size: 0.72rem; color: #22c55e; font-weight: 600;">Register</span>
            </div>
            <div style="flex: 1; height: 2px; background: #22c55e; margin: 0 6px; margin-bottom: 22px;"></div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(34,197,94,0.15); border: 2px solid #22c55e; color: #22c55e; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">✓</div>
                <span style="font-size: 0.72rem; color: #22c55e; font-weight: 600; white-space: nowrap;">Verified</span>
            </div>
            <div style="flex: 1; height: 2px; background: #D1D9EF; margin: 0 6px; margin-bottom: 22px;"></div>
            {{-- Step 3 active --}}
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #2563EB; color: #fff; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 4px rgba(37,99,235,0.15);">✓</div>
                <span style="font-size: 0.72rem; color: #2563EB; font-weight: 600; white-space: nowrap;">Activate</span>
            </div>
            <div style="flex: 1; height: 2px; background: #D1D9EF; margin: 0 6px; margin-bottom: 22px;"></div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #F1F5FB; border: 2px solid #D1D9EF; color: #9CA3AF; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">4</div>
                <span style="font-size: 0.72rem; color: #9CA3AF; white-space: nowrap;">Login</span>
            </div>
        </div>

        {{-- ── Success Card ─────────────────────────────────────────────── --}}
        <div class="glass-panel animate-fade-in" style="padding: 52px 44px; text-align: center;">

            {{-- Animated checkmark --}}
            <div style="margin: 0 auto 24px; width: 88px; height: 88px; border-radius: 50%; background: rgba(34,197,94,0.1); border: 3px solid #22c55e; display: flex; align-items: center; justify-content: center; animation: popIn 0.5s cubic-bezier(0.175,0.885,0.32,1.275);">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <h2 style="color: #4ade80; font-size: 1.8rem; margin: 0 0 10px; font-weight: 700;">Account Activated!</h2>
            <p style="color: var(--light-gray); font-size: 0.95rem; line-height: 1.7; margin: 0 0 32px;">
                Your email has been verified and your VeriLens AI account is now <strong style="color: #4ade80;">fully active</strong>.<br>
                You can now log in and start analyzing news with AI.
            </p>

            {{-- Feature highlights --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 36px;">
                <div style="background: #F1F5FB; border: 1px solid #E5EAF3; border-radius: 10px; padding: 14px 10px;">
                    <div style="font-size: 1.4rem; margin-bottom: 6px;">🔗</div>
                    <div style="font-size: 0.78rem; color: #4B5563; line-height: 1.4;">URL<br>Verification</div>
                </div>
                <div style="background: #F1F5FB; border: 1px solid #E5EAF3; border-radius: 10px; padding: 14px 10px;">
                    <div style="font-size: 1.4rem; margin-bottom: 6px;">📝</div>
                    <div style="font-size: 0.78rem; color: #4B5563; line-height: 1.4;">Text<br>Analysis</div>
                </div>
                <div style="background: #F1F5FB; border: 1px solid #E5EAF3; border-radius: 10px; padding: 14px 10px;">
                    <div style="font-size: 1.4rem; margin-bottom: 6px;">🖼</div>
                    <div style="font-size: 0.78rem; color: #4B5563; line-height: 1.4;">Image<br>OCR</div>
                </div>
            </div>

            {{-- Auto-redirect countdown --}}
            <p style="color: #4B5563; font-size: 0.82rem; margin-bottom: 18px;">
                Redirecting to login in <span id="redirect-count" style="color: #2563EB; font-weight: 700;">5</span>s…
            </p>

            <a href="{{ route('login') }}?verified=1" class="btn-primary"
               style="display: inline-block; text-decoration: none; padding: 13px 40px; font-size: 1rem; letter-spacing: 0.3px;">
                Login Now →
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes popIn {
        from { opacity: 0; transform: scale(0.5); }
        to   { opacity: 1; transform: scale(1); }
    }
</style>

<script>
    let count = 5;
    const el = document.getElementById('redirect-count');
    const interval = setInterval(function () {
        count--;
        if (el) el.textContent = count;
        if (count <= 0) {
            clearInterval(interval);
            window.location.href = '{{ route("login") }}?verified=1';
        }
    }, 1000);
</script>
@endsection

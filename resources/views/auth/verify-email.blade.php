@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; padding: 40px 20px 80px;">
    <div style="width: 100%; max-width: 520px;">

        {{-- ── Step Indicator ─────────────────────────────────────────── --}}
        <div style="display: flex; align-items: center; justify-content: center; gap: 0; margin-bottom: 36px;">
            {{-- Step 1 done --}}
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(34,197,94,0.15); border: 2px solid #22c55e; color: #22c55e; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">✓</div>
                <span style="font-size: 0.72rem; color: #22c55e; font-weight: 600;">Register</span>
            </div>
            <div style="flex: 1; height: 2px; background: #22c55e; margin: 0 6px; margin-bottom: 22px;"></div>
            {{-- Step 2 active --}}
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #2563EB; color: #fff; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 4px rgba(37,99,235,0.15);">2</div>
                <span style="font-size: 0.72rem; color: #2563EB; font-weight: 600; white-space: nowrap;">Verify Email</span>
            </div>
            <div style="flex: 1; height: 2px; background: #D1D9EF; margin: 0 6px; margin-bottom: 22px;"></div>
            {{-- Step 3 --}}
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #F1F5FB; border: 2px solid #D1D9EF; color: #9CA3AF; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">3</div>
                <span style="font-size: 0.72rem; color: #9CA3AF; white-space: nowrap;">Activate</span>
            </div>
            <div style="flex: 1; height: 2px; background: #D1D9EF; margin: 0 6px; margin-bottom: 22px;"></div>
            {{-- Step 4 --}}
            <div style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #F1F5FB; border: 2px solid #D1D9EF; color: #9CA3AF; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; justify-content: center;">4</div>
                <span style="font-size: 0.72rem; color: #9CA3AF; white-space: nowrap;">Login</span>
            </div>
        </div>

        {{-- ── Card ────────────────────────────────────────────────────── --}}
        <div class="glass-panel animate-fade-in" style="padding: 40px 44px;">

            <div style="text-align: center; margin-bottom: 28px;">
                <div style="font-size: 2.4rem; margin-bottom: 10px;">📧</div>
                <h2 style="color: #1E2D4E; margin: 0 0 8px; font-size: 1.6rem; font-weight: 700;">Verify Your Email</h2>
                <p style="color: #4B5563; font-size: 0.9rem; margin: 0; line-height: 1.6;">
                    We sent a 6-digit code to your email.<br>
                    Enter it below to activate your account.
                </p>
            </div>

            {{-- Email sent success flash --}}
            @if (session('status'))
                <div id="status-box" style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.3); padding: 10px 14px; border-radius: 10px; margin-bottom: 20px; color: #4ade80; font-size: 0.875rem; text-align: center;">
                    ✅ {{ session('status') }}
                </div>
            @endif

            {{-- Message box (JS-driven) --}}
            <div id="msg-box" style="display:none; padding: 10px 14px; border-radius: 10px; margin-bottom: 20px; font-size: 0.875rem; text-align: center;"></div>

            {{-- OTP Expiry countdown --}}
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="font-size: 0.82rem; color: #4B5563;">Code expires in </span>
                <span id="countdown" style="font-size: 0.82rem; color: #2563EB; font-weight: 700; font-variant-numeric: tabular-nums;">5:00</span>
            </div>

            {{-- 6 OTP digit boxes --}}
            <div id="otp-boxes" style="display: flex; justify-content: center; gap: 10px; margin-bottom: 28px;">
                @for ($i = 0; $i < 6; $i++)
                    <input
                        type="text"
                        inputmode="numeric"
                        maxlength="1"
                        data-index="{{ $i }}"
                        class="otp-digit"
                        style="
                            width: 52px; height: 60px;
                            text-align: center;
                            font-size: 1.6rem; font-weight: 700;
                            background: #FFFFFF;
                            border: 2px solid #D1D9EF;
                            border-radius: 12px;
                            color: #2563EB;
                            outline: none;
                            transition: border-color 0.2s, box-shadow 0.2s;
                            caret-color: #2563EB;
                        "
                    >
                @endfor
            </div>

            {{-- Hidden real input for CSRF submit --}}
            <input type="hidden" id="otp-hidden" value="">

            {{-- Verify button --}}
            <button id="verify-btn" class="btn-primary"
                    style="width: 100%; padding: 14px; font-size: 1rem; display: flex; align-items: center; justify-content: center; gap: 10px;"
                    onclick="submitOtp()">
                <span id="verify-text">Verify &amp; Activate Account</span>
                <span id="verify-spinner" style="display:none; width:18px; height:18px; border:2px solid rgba(255,255,255,0.3); border-top-color:white; border-radius:50%; animation:spin 0.7s linear infinite;"></span>
            </button>

            {{-- Resend --}}
            <div style="text-align: center; margin-top: 22px;">
                <span style="color: #4B5563; font-size: 0.875rem;">Didn't get the code? </span>
                <button id="resend-btn" onclick="resendOtp()"
                        style="background: none; border: none; color: #2563EB; font-size: 0.875rem; cursor: pointer; text-decoration: underline; padding: 0;">
                    Resend OTP
                </button>
                <span id="resend-timer" style="display:none; color: #4B5563; font-size: 0.82rem; margin-left: 6px;"></span>
            </div>

            {{-- Back link --}}
            <p style="text-align: center; margin-top: 20px; margin-bottom: 0;">
                <a href="{{ route('register') }}" style="color: #9CA3AF; font-size: 0.8rem; text-decoration: none;">
                    ← Wrong email? Register again
                </a>
            </p>
        </div>
    </div>
</div>

<style>
    .otp-digit:focus {
        border-color: #2563EB !important;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.14);
        background: #FAFBFF !important;
    }
    .otp-digit.filled {
        border-color: rgba(37,99,235,0.5) !important;
    }
    .otp-digit.error {
        border-color: rgba(220,38,38,0.7) !important;
        animation: shake 0.35s ease;
    }
    @keyframes shake {
        0%,100% { transform: translateX(0); }
        25%      { transform: translateX(-5px); }
        75%      { transform: translateX(5px); }
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<script>
(function () {
    const digits   = document.querySelectorAll('.otp-digit');
    const verifyBtn = document.getElementById('verify-btn');
    const verifyText = document.getElementById('verify-text');
    const verifySpinner = document.getElementById('verify-spinner');
    const msgBox   = document.getElementById('msg-box');
    const resendBtn = document.getElementById('resend-btn');
    const resendTimer = document.getElementById('resend-timer');
    const csrfToken = '{{ csrf_token() }}';

    // ── OTP expiry countdown (5 min) ─────────────────────────────────────
    let expirySeconds = 5 * 60;
    const countdownEl = document.getElementById('countdown');

    const expiryInterval = setInterval(function () {
        expirySeconds--;
        if (expirySeconds <= 0) {
            clearInterval(expiryInterval);
            countdownEl.textContent = '0:00';
            countdownEl.style.color = '#ef4444';
            showMsg('⏰ Code has expired. Please request a new OTP.', true);
            disableDigits(true);
            verifyBtn.disabled = true;
        } else {
            const m = Math.floor(expirySeconds / 60);
            const s = expirySeconds % 60;
            countdownEl.textContent = m + ':' + String(s).padStart(2, '0');
            if (expirySeconds <= 60) countdownEl.style.color = '#ef4444';
        }
    }, 1000);

    // ── Digit box behaviour ───────────────────────────────────────────────
    digits.forEach(function (input, idx) {
        input.addEventListener('focus', function () { this.select(); });

        input.addEventListener('input', function (e) {
            const val = this.value.replace(/\D/g, '');
            this.value = val ? val[0] : '';
            this.classList.toggle('filled', !!this.value);

            if (this.value && idx < 5) digits[idx + 1].focus();

            // Auto-submit when all 6 filled
            const code = getCode();
            if (code.length === 6) submitOtp();
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                digits[idx - 1].value = '';
                digits[idx - 1].classList.remove('filled');
                digits[idx - 1].focus();
            }
            if (e.key === 'ArrowLeft' && idx > 0) digits[idx - 1].focus();
            if (e.key === 'ArrowRight' && idx < 5) digits[idx + 1].focus();
        });

        // Handle paste on any box
        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            text.split('').forEach(function (ch, i) {
                if (digits[i]) { digits[i].value = ch; digits[i].classList.add('filled'); }
            });
            if (text.length > 0) digits[Math.min(text.length, 5)].focus();
            if (text.length === 6) submitOtp();
        });
    });

    digits[0].focus();

    // ── Helpers ──────────────────────────────────────────────────────────
    function getCode() {
        return Array.from(digits).map(function (d) { return d.value; }).join('');
    }

    function showMsg(text, isError) {
        msgBox.style.display = 'block';
        msgBox.style.background    = isError ? 'rgba(239,68,68,0.07)'   : 'rgba(22,163,74,0.08)';
        msgBox.style.border        = isError ? '1px solid rgba(239,68,68,0.3)' : '1px solid rgba(22,163,74,0.3)';
        msgBox.style.color         = isError ? '#DC2626' : '#16a34a';
        msgBox.textContent         = text;
    }

    function shakeBoxes() {
        digits.forEach(function (d) { d.classList.add('error'); });
        setTimeout(function () { digits.forEach(function (d) { d.classList.remove('error'); }); }, 400);
    }

    function disableDigits(state) {
        digits.forEach(function (d) { d.disabled = state; });
    }

    function setBusy(state) {
        verifyBtn.disabled = state;
        verifyText.textContent = state ? 'Verifying…' : 'Verify & Activate Account';
        verifySpinner.style.display = state ? 'inline-block' : 'none';
    }

    // ── Submit OTP ────────────────────────────────────────────────────────
    window.submitOtp = async function () {
        const code = getCode();
        if (code.length !== 6) { showMsg('Please enter all 6 digits.', true); shakeBoxes(); return; }

        setBusy(true);

        try {
            const res  = await fetch('{{ route("otp.verify") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ otp: code }),
            });
            const data = await res.json();

            if (data.success) {
                clearInterval(expiryInterval);
                // All boxes go green
                digits.forEach(function (d) {
                    d.style.borderColor = '#22c55e';
                    d.style.color = '#22c55e';
                });
                showMsg('✅ ' + data.message, false);
                setTimeout(function () { window.location.href = data.redirect; }, 900);
            } else {
                showMsg('⚠ ' + data.message, true);
                shakeBoxes();
                setBusy(false);
                if (data.redirect) setTimeout(function () { window.location.href = data.redirect; }, 1800);
                if (data.expired) { disableDigits(true); verifyBtn.disabled = true; }
            }
        } catch (err) {
            showMsg('Something went wrong. Please try again.', true);
            setBusy(false);
        }
    };

    // ── Resend OTP (60-second cooldown) ──────────────────────────────────
    let resendCooldown = 0;
    let resendInterval = null;

    function startResendCooldown(seconds) {
        resendCooldown = seconds;
        resendBtn.disabled = true;
        resendTimer.style.display = 'inline';
        resendInterval = setInterval(function () {
            resendCooldown--;
            resendTimer.textContent = '(' + resendCooldown + 's)';
            if (resendCooldown <= 0) {
                clearInterval(resendInterval);
                resendBtn.disabled = false;
                resendTimer.style.display = 'none';
            }
        }, 1000);
    }

    window.resendOtp = async function () {
        resendBtn.disabled = true;
        resendBtn.textContent = 'Sending…';

        try {
            const res  = await fetch('{{ route("otp.resend") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            const data = await res.json();

            showMsg((data.success ? '✅ ' : '⚠ ') + data.message, !data.success);

            if (data.success) {
                // Reset expiry timer
                expirySeconds = 5 * 60;
                countdownEl.style.color = '#2563EB';
                disableDigits(false);
                verifyBtn.disabled = false;
                // Clear boxes
                digits.forEach(function (d) {
                    d.value = '';
                    d.classList.remove('filled', 'error');
                    d.style.borderColor = '';
                    d.style.color = '';
                });
                digits[0].focus();
                startResendCooldown(60);
            } else {
                startResendCooldown(30);
            }
        } catch (err) {
            showMsg('Could not resend code. Please try again.', true);
        }

        resendBtn.textContent = 'Resend OTP';
    };
})();
</script>
@endsection

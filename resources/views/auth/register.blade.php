<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - AI News Fact Checker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #2563EB;
            --color-primary-hover: #1D4ED8;
            --color-dark: #0f172a;
            --color-light: #f8fafc;
            --color-text: #334155;
            --color-text-muted: #64748b;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f4f8 0%, #ffffff 100%);
            color: var(--color-text);
            position: relative;
            overflow-x: hidden;
        }
        /* Abstract Background Elements */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.5;
            z-index: 0;
            animation: floatShape 10s infinite alternate ease-in-out;
        }
        .bg-shape-1 { width: 500px; height: 500px; background: rgba(37, 99, 235, 0.2); top: -100px; right: -100px; }
        .bg-shape-2 { width: 400px; height: 400px; background: rgba(14, 165, 233, 0.2); bottom: -100px; left: -50px; animation-delay: -5s; }
        @keyframes floatShape {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-30px, -50px) scale(1.1); }
        }
        .auth-container {
            width: 100%;
            max-width: 560px;
            padding: 20px;
            position: relative;
            z-index: 1;
            margin: 40px 0;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .auth-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--color-dark);
            margin-bottom: 8px;
        }
        .auth-header p {
            color: var(--color-text-muted);
            font-size: 1rem;
        }
        .alert {
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert-error { background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.2); color: #dc2626; }
        .row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 8px;
        }
        .form-input-wrap {
            position: relative;
        }
        .form-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .form-input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            color: var(--color-dark);
            transition: all 0.3s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input.err { border-color: rgba(220, 38, 38, 0.5); }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
        }
        .input-hint {
            display: block;
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 6px;
        }
        .match-msg {
            display: block;
            font-size: 0.75rem;
            margin-top: 6px;
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-submit:hover:not(:disabled) {
            background: var(--color-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }
        .btn-submit:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
        .auth-footer {
            text-align: center;
            margin-top: 32px;
            font-size: 0.95rem;
            color: var(--color-text-muted);
        }
        .auth-footer a { color: var(--color-primary); font-weight: 700; text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }
        @media (max-width: 540px) {
            .row-grid { grid-template-columns: 1fr; gap: 0; }
            .auth-card { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Join VeriLens AI to start analyzing news with AI.</p>
            </div>
            @if ($errors->any())
            <div class="alert alert-error">
                <span>⚠</span>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif
            <form action="{{ route('register') }}" method="POST" id="registerForm" novalidate>
                @csrf
                <div class="row-grid">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <div class="form-input-wrap">
                            <span class="form-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
                            <input type="text" id="name" name="name" class="form-input {{ $errors->has('name') ? 'err' : '' }}" value="{{ old('name') }}" placeholder="John Silva" required autofocus>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="username">Username</label>
                        <div class="form-input-wrap">
                            <span class="form-icon">@</span>
                            <input type="text" id="username" name="username" class="form-input {{ $errors->has('username') ? 'err' : '' }}" value="{{ old('username') }}" placeholder="john_silva99" required pattern="[a-zA-Z0-9_\-]+" title="Letters, numbers, _ and - only">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="form-input-wrap">
                        <span class="form-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></span>
                        <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'err' : '' }}" value="{{ old('email') }}" placeholder="you@example.com" required>
                    </div>
                    <span class="input-hint">We'll send a verification code to this address.</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <div class="form-input-wrap">
                        <span class="form-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></span>
                        <input type="tel" id="phone" name="phone" class="form-input {{ $errors->has('phone') ? 'err' : '' }}" value="{{ old('phone') }}" placeholder="+94 77 123 4567" required>
                    </div>
                </div>
                <div class="row-grid">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="form-input-wrap">
                            <span class="form-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg></span>
                            <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'err' : '' }}" placeholder="Min. 8 characters" required>
                            <button type="button" class="password-toggle" onclick="togglePwd('password', this)">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm Password</label>
                        <div class="form-input-wrap">
                            <span class="form-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg></span>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Re-enter password" required oninput="checkMatch()">
                            <button type="button" class="password-toggle" onclick="togglePwd('password_confirmation', this)">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                        <span id="matchLabel" class="match-msg"></span>
                    </div>
                </div>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span id="submitText">Create Account & Send OTP</span>
                </button>
            </form>
            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </div>
        </div>
    </div>
    <script>
        function togglePwd(id, btn) {
            const f = document.getElementById(id);
            if (f.type === 'password') { 
                f.type = 'text'; 
                btn.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>';
            } else { 
                f.type = 'password'; 
                btn.innerHTML = '<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
            }
        }
        function checkMatch() {
            const pw = document.getElementById('password').value;
            const cf = document.getElementById('password_confirmation').value;
            const lbl = document.getElementById('matchLabel');
            if (!cf) { lbl.textContent = ''; return; }
            if (pw === cf) { lbl.textContent = '✔ Passwords match'; lbl.style.color = '#16a34a'; }
            else { lbl.textContent = '✘ Passwords do not match'; lbl.style.color = '#dc2626'; }
        }
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const pw = document.getElementById('password').value;
            const cf = document.getElementById('password_confirmation').value;
            if (pw !== cf) {
                e.preventDefault();
                const lbl = document.getElementById('matchLabel');
                lbl.textContent = '✘ Passwords do not match';
                lbl.style.color = '#dc2626';
                return;
            }
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            document.getElementById('submitText').textContent = 'Sending OTP...';
        });
    </script>
</body>
</html>

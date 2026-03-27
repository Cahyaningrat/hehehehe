<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #eef0f0;
            --surface:      #eef0f0;
            --surface2:     #ffffff;
            --border:       #eef0f0;
            --border-focus: #3b82f6;
            --text:         #0f172a;
            --muted:        #64748b;
            --accent:       #3b82f6;
            --accent2:      #6366f1;
            --success:      #10b981;
            --gold:         #f59e0b;
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow: hidden;
        }

        .wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Left Panel ── */
        .left-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 80px;
            background: var(--surface);
            animation: fadeSlideLeft 0.9s cubic-bezier(0.16,1,0.3,1) both;
        }

        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .brand-name { font-weight: 700; font-size: 23px; letter-spacing: -1.3px; color: var(--text); }

        .left-mid { display: flex; flex-direction: column; }

        .tagline {
            font-size: 44px; font-weight: 800;
            line-height: 1.1; letter-spacing: -1.5px;
            margin-bottom: 18px; color: var(--text);
        }
        .tagline .highlight {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .tagline-sub {
            font-size: 15px; color: var(--muted);
            line-height: 1.75; max-width: 380px;
            margin-bottom: 40px; font-weight: 400;
        }

        .features { display: flex; flex-direction: column; gap: 22px; }
        .feature-item {
            display: flex; align-items: flex-start; gap: 14px;
            opacity: 0; animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .feature-item:nth-child(1) { animation-delay: 0.45s; }
        .feature-item:nth-child(2) { animation-delay: 0.60s; }
        .feature-item:nth-child(3) { animation-delay: 0.75s; }

        .feature-icon {
            width: 36px; height: 36px; flex-shrink: 0;
            background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .feature-icon svg { width: 16px; height: 16px; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .feature-title { font-size: 14px; font-weight: 700; margin-bottom: 3px; color: var(--text); letter-spacing: -0.2px; }
        .feature-desc  { font-size: 13px; color: var(--muted); line-height: 1.6; font-weight: 400; }

        .left-bottom { height: 40px; }

        /* ── Right Panel ── */
        .right-panel {
            display: flex; align-items: center; justify-content: center;
            padding: 72px 80px; background: var(--bg);
            animation: fadeSlideRight 0.9s cubic-bezier(0.16,1,0.3,1) both;
        }

        .form-card {
            width: 100%; max-width: 420px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 20px; padding: 40px 40px 36px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
        }

        .form-header { margin-bottom: 28px; }
        .form-title { font-size: 28px; font-weight: 800; letter-spacing: -0.6px; margin-bottom: 7px; color: var(--text); }
        .form-sub { font-size: 14px; color: var(--muted); font-weight: 400; }
        .form-sub a { color: var(--accent); text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .form-sub a:hover { color: var(--accent2); text-decoration: underline; }

        .alert { padding: 11px 14px; border-radius: 10px; margin-bottom: 20px; font-size: 13px; font-weight: 500; animation: slideDown 0.5s forwards; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

        .field { margin-bottom: 20px; }
        .field-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 8px; letter-spacing: -0.1px; }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
        .field-icon svg { width: 15px; height: 15px; fill: currentColor; display: block; }
        .field-input {
            width: 100%; padding: 11px 13px 11px 40px;
            background: var(--surface2); border: 1.5px solid var(--border); border-radius: 10px;
            color: var(--text); font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 400; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .field-input::placeholder { color: #b0bec5; }
        .field-input:focus { border-color: var(--border-focus); background: var(--surface2); box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }

        .toggle-pw {
            position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #94a3b8; padding: 4px; transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--text); }
        .toggle-pw svg { width: 15px; height: 15px; display: block; fill: currentColor; }

        .password-hint {
            font-size: 12px; color: var(--muted);
            margin-top: 6px; font-weight: 400;
        }
        .password-hint.valid { color: var(--success); font-weight: 500; }

        .submit-btn {
            width: 100%; padding: 13px;
            background: var(--accent); border: none; border-radius: 10px; color: white;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(59,130,246,0.3);
            display: flex; align-items: center; justify-content: center; gap: 6px;
            letter-spacing: -0.2px;
        }
        .submit-btn:hover { background: #2563eb; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(59,130,246,0.35); }
        .submit-btn:active { transform: translateY(0); }
        .submit-btn:disabled { opacity: 0.65; cursor: not-allowed; }

        .back-link { text-align: center; margin-top: 18px; }
        .back-link a { color: var(--muted); text-decoration: none; font-size: 13.5px; font-weight: 500; transition: color 0.2s; }
        .back-link a:hover { color: var(--accent); }

        .loading-spinner {
            display: inline-block; width: 15px; height: 15px;
            border: 2px solid rgba(255,255,255,0.35); border-radius: 50%;
            border-top-color: white; animation: spin 0.8s linear infinite;
        }

        @keyframes fadeSlideLeft  { from { opacity:0; transform:translateX(-28px); } to { opacity:1; transform:translateX(0); } }
        @keyframes fadeSlideRight { from { opacity:0; transform:translateX(28px);  } to { opacity:1; transform:translateX(0); } }
        @keyframes fadeUp   { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
        @keyframes slideDown{ from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
        @keyframes spin     { to { transform:rotate(360deg); } }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- LEFT -->
    <div class="left-panel">

        <div class="brand">
            <div class="brand-icon">
                 <img src="{{ asset('img/logo.png') }}" 
                alt="StackUp Logo" 
                style="width: 48px; height: 48px; object-fit: contain; border-radius: 11px;">
        </div>
            <span class="brand-name">StackUp</span>
        </div>

        <div class="left-mid">
            <h1 class="tagline">Create new<br><span class="highlight">password</span></h1>
            <p class="tagline-sub">Your new password must be different from previously used passwords.</p>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--accent)">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Strong Password</div>
                        <div class="feature-desc">Min 8 chars with letters & numbers.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--success)">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4M12 8h.01"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Secure Encryption</div>
                        <div class="feature-desc">Your password is hashed and encrypted.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--gold)">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Instant Access</div>
                        <div class="feature-desc">Login with new password immediately.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="left-bottom"></div>

    </div>

    <!-- RIGHT -->
    <div class="right-panel">
        <div class="form-card">

            <div class="form-header">
                <div class="form-title">Reset password</div>
                <div class="form-sub">
                    Remember your password? <a href="{{ route('login') }}">Back to login →</a>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" id="resetPasswordForm">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label class="field-label">Email Address</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </span>
                        <input type="email"
                               name="email"
                               class="field-input @error('email') is-invalid @enderror"
                               placeholder="you@company.com"
                               value="{{ old('email', $email ?? '') }}"
                               required
                               readonly/>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">New Password</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <input type="password"
                               name="password"
                               id="password"
                               class="field-input @error('password') is-invalid @enderror"
                               placeholder="Enter new password"
                               required/>
                        <button type="button" class="toggle-pw" onclick="togglePassword('password', this)">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                    <div class="password-hint" id="password-hint">
                        Min. 8 characters with letters & numbers
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">Confirm Password</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="field-input"
                               placeholder="Confirm new password"
                               required/>
                        <button type="button" class="toggle-pw" onclick="togglePassword('password_confirmation', this)">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="submit-btn" class="submit-btn">
                    Reset password
                </button>

                <div class="back-link">
                    <a href="{{ route('login') }}">← Back to login</a>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('svg');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd"/><path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"/>';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>';
        }
    }

    document.getElementById('password')?.addEventListener('input', function() {
        const hint = document.getElementById('password-hint');
        const password = this.value;
        if (password.length >= 8 && /[a-zA-Z]/.test(password) && /[0-9]/.test(password)) {
            hint.classList.add('valid');
            hint.innerText = '✓ Strong password';
        } else {
            hint.classList.remove('valid');
            hint.innerText = 'Min. 8 characters with letters & numbers';
        }
    });

    document.getElementById('resetPasswordForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.innerHTML = '<span class="loading-spinner"></span> Resetting...';
        btn.disabled = true;
    });
</script>

</body>
</html>
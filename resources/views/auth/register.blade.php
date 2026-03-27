<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Create Account</title>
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
      --error:        #ef4444;
    }

    html, body {
      height: 100%;
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      overflow: hidden;
    }

    /* ── Layout ────────────────────────────── */
    .wrapper {
      position: relative; z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      height: 100vh;
      overflow: hidden;
    }

    /* ── Left Panel ── white bg ────────────── */
    .left-panel {
      display: flex; flex-direction: column; justify-content: space-between;
      padding: 56px 80px 56px;
      border-right: none;
      position: relative;
      background: var(--surface);
      animation: fadeSlideLeft 0.9s cubic-bezier(0.16,1,0.3,1) both;
    }

    .left-panel::after { display: none; }

    .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .brand-icon svg { width: 20px; height: 20px; stroke: white; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .brand-name { font-weight: 700; font-size: 23px; letter-spacing: -1.3px; color: var(--text); }

    .tagline {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 44px; font-weight: 800;
      line-height: 1.1; letter-spacing: -1.5px;
      margin-bottom: 18px;
      color: var(--text);
    }

    .tagline .highlight {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .tagline-sub {
      font-size: 15px; color: var(--muted);
      line-height: 1.75; max-width: 400px;
      margin-bottom: 36px;
      font-weight: 400;
    }

    .features { display: flex; flex-direction: column; gap: 24px; }

    .feature-item {
      display: flex; align-items: flex-start; gap: 14px;
      opacity: 0;
      animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) forwards;
    }
    .feature-item:nth-child(1) { animation-delay: 0.45s; }
    .feature-item:nth-child(2) { animation-delay: 0.60s; }
    .feature-item:nth-child(3) { animation-delay: 0.75s; }

    .feature-icon {
      width: 36px; height: 36px; flex-shrink: 0;
      background: #f1f5f9;
      border: 1px solid #e2e8f0;
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      overflow-y: auto;
    }
    .feature-icon svg {
      width: 16px; height: 16px; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .feature-title {
      font-size: 14px; font-weight: 700; margin-bottom: 3px;
      color: var(--text); letter-spacing: -0.2px;
    }
    .feature-desc {
      font-size: 13px; color: var(--muted); line-height: 1.6; font-weight: 400;
    }

    /* ── Right Panel ── grey bg ────────────── */
    .right-panel {
      display: flex;
      align-items: flex-start;
      justify-content: center;
      overflow-y: auto;
      padding: 120px 72px 80px;
      background: var(--bg);
      animation: fadeSlideRight 0.9s cubic-bezier(0.16,1,0.3,1) both;
    }

    .form-card {
      width: 100%; max-width: 420px;
      background: var(--surface);
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 40px 40px 36px;
      box-shadow: 0 2px 12px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
    }

    .form-header { margin-bottom: 32px; }

    .form-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 28px; font-weight: 800;
      letter-spacing: -0.6px; margin-bottom: 7px;
      color: var(--text);
    }

    .form-sub {
      font-size: 14px; color: var(--muted); font-weight: 400;
    }
    .form-sub a {
      color: var(--accent); text-decoration: none; font-weight: 500; transition: color 0.2s;
    }
    .form-sub a:hover {
      color: var(--accent2); text-decoration: underline;
    }

    /* ── Alerts ────────────────────────────── */
    .alert {
      padding: 11px 14px;
      border-radius: 10px;
      margin-bottom: 20px;
      font-size: 13px;
      font-weight: 500;
      opacity: 0;
      animation: slideDown 0.5s forwards;
    }

    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    .alert-success {
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      color: #15803d;
    }

    /* ── Fields ────────────────────────────── */
    .field { margin-bottom: 16px; }

    .field-label {
      display: block;
      font-size: 13px; font-weight: 600;
      color: var(--text); margin-bottom: 8px;
      letter-spacing: -0.1px;
    }

    .field-wrap { position: relative; }

    .field-icon {
      position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
      color: #94a3b8; pointer-events: none;
    }
    .field-icon svg { width: 15px; height: 15px; fill: currentColor; display: block; }

    .field-input {
      width: 100%;
      padding: 11px 13px 11px 40px;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      color: var(--text); font-size: 14px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 400;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .field-input::placeholder { color: #b0bec5; }
    .field-input:focus {
      border-color: var(--border-focus);
      background: var(--surface);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }

    .toggle-pw {
      position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: #94a3b8; padding: 4px; transition: color 0.2s;
    }
    .toggle-pw:hover { color: var(--text); }
    .toggle-pw svg { width: 15px; height: 15px; display: block; fill: currentColor; }

    /* ── Terms ─────────────────────────── */
    .terms {
      font-size: 12px; color: var(--muted); line-height: 1.5;
      text-align: center; margin: 16px 0 20px;
      font-weight: 400;
    }
    .terms a {
      color: var(--accent); text-decoration: none; font-weight: 500;
    }
    .terms a:hover {
      color: var(--accent2); text-decoration: underline;
    }

    /* ── Submit ────────────────────────────── */
    .submit-btn {
      width: 100%; padding: 13px;
      background: var(--accent);
      border: none; border-radius: 10px; color: white;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 15px; font-weight: 700;
      cursor: pointer; position: relative; overflow: hidden;
      transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(59,130,246,0.3);
      display: flex; align-items: center; justify-content: center; gap: 6px;
      letter-spacing: -0.2px;
    }
    .submit-btn::before { display: none; }
    .submit-btn:hover {
      background: #2563eb;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(59,130,246,0.35);
    }
    .submit-btn:active { transform: translateY(0); }
    .submit-btn:disabled { opacity: 0.65; cursor: not-allowed; }

    /* ── Divider ───────────────────────────── */
    .divider {
      display: flex; align-items: center; gap: 12px;
      margin: 22px 0 18px;
      color: #b0bec5; font-size: 12.5px;
      font-weight: 500;
    }
    .divider::before, .divider::after {
      content: ''; flex: 1; height: 1px; background: #e2e8f0;
    }

    /* ── SSO ───────────────────────────────── */
    .sso-row {
      display: grid;
      grid-template-columns: 1fr;
      gap: 10px;
      margin-top: 0;
    }

    .sso-btn {
      display: flex; align-items: center; justify-content: center; gap: 9px;
      padding: 12px;
      background: var(--surface);
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      color: var(--text); font-size: 14px; font-weight: 600;
      cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif;
      transition: border-color 0.2s, background 0.2s, transform 0.15s;
      width: 100%; letter-spacing: -0.1px;
    }
    .sso-btn:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
      transform: translateY(-1px);
    }
    .sso-btn svg { width: 18px; height: 18px; }

    /* ── Animations ────────────────────────── */
    @keyframes fadeSlideLeft {
      from { opacity: 0; transform: translateX(-28px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeSlideRight {
      from { opacity: 0; transform: translateX(28px); }
      to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .loading-spinner {
      display: inline-block;
      width: 15px; height: 15px;
      border: 2px solid rgba(255,255,255,0.35);
      border-radius: 50%;
      border-top-color: white;
      animation: spin 0.8s linear infinite;
    }
  </style>
</head>
<body>

<div class="wrapper">

  <!-- LEFT: Branding (sama dengan login) -->
  <div class="left-panel">
   <div class="brand">
            <div class="brand-icon">
                 <img src="{{ asset('img/logo.png') }}" 
                alt="StackUp Logo" 
                style="width: 48px; height: 48px; object-fit: contain; border-radius: 11px;">
        </div>
            <span class="brand-name">StackUp</span>
        </div>

    <h1 class="tagline">Work smarter,<br>deliver <span class="highlight">faster.</span></h1>
    <p class="tagline-sub">The all-in-one task and workflow platform that helps modern teams stay organized, aligned, and on track — every single day.</p>

    <div class="features">
      <div class="feature-item">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" stroke="var(--accent)"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
        </div>
        <div>
          <div class="feature-title">Smart Task Management</div>
          <div class="feature-desc">Prioritize, assign, and track tasks with intelligent automation built in.</div>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" stroke="var(--success)"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
        </div>
        <div>
          <div class="feature-title">Automated Workflows</div>
          <div class="feature-desc">Build no-code automations that eliminate repetitive work for your team.</div>
        </div>
      </div>

      <div class="feature-item">
        <div class="feature-icon">
          <svg viewBox="0 0 24 24" stroke="var(--gold)"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div>
          <div class="feature-title">Real-Time Collaboration</div>
          <div class="feature-desc">Keep your team in sync with shared boards, comments, and live updates.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT: Register Form (style disamakan dengan login) -->
  <div class="right-panel">
    <div class="form-card">
      <div class="form-header">
        <div class="form-title">Create account</div>
        <div class="form-sub">Already have an account? <a href="/login">Sign in →</a></div>
      </div>

      <div id="error-message" class="alert alert-error" style="display: none;"></div>
      <div id="success-message" class="alert alert-success" style="display: none;"></div>

      <form id="registerForm">
        <div class="field">
          <label class="field-label">Full Name</label>
          <div class="field-wrap">
            <span class="field-icon">
              <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
            </span>
            <input type="text" id="name" class="field-input" placeholder="John Doe" required/>
          </div>
        </div>

        <div class="field">
          <label class="field-label">Email Address</label>
          <div class="field-wrap">
            <span class="field-icon">
              <svg viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
            </span>
            <input type="email" id="email" class="field-input" placeholder="you@company.com" required/>
          </div>
        </div>

        <div class="field">
          <label class="field-label">Password</label>
          <div class="field-wrap">
            <span class="field-icon">
              <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
            </span>
            <input type="password" id="password" class="field-input" placeholder="Create a password" required/>
            <button type="button" class="toggle-pw" onclick="togglePassword('password', this)">
              <svg viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="field">
          <label class="field-label">Confirm Password</label>
          <div class="field-wrap">
            <span class="field-icon">
              <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
            </span>
            <input type="password" id="password_confirmation" class="field-input" placeholder="Confirm your password" required/>
            <button type="button" class="toggle-pw" onclick="togglePassword('password_confirmation', this)">
              <svg viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="terms">
          By creating an account, you agree to our 
          <a href="#">Terms of Service</a> and 
          <a href="#">Privacy Policy</a>.
        </div>

        <button type="submit" id="submit-btn" class="submit-btn">Create account</button>
      </form>

      <div class="divider">or sign up with</div>

      <div class="sso-row">
        <button class="sso-btn" onclick="handleGoogleLogin()">
          <svg viewBox="0 0 24 24">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Sign up with Google
        </button>
      </div>
    </div>
  </div>

</div>

<script>
  // Toggle password visibility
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

  // Handle register form submission
  document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submit-btn');
    const originalText = submitBtn.innerText;
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');
    
    // Hide previous messages
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    
    // Show loading state
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Creating account...';
    submitBtn.disabled = true;
    
    const formData = {
      name: document.getElementById('name').value,
      email: document.getElementById('email').value,
      password: document.getElementById('password').value,
      password_confirmation: document.getElementById('password_confirmation').value
    };

    // Simple client-side password match validation
    if (formData.password !== formData.password_confirmation) {
      errorDiv.innerText = 'Passwords do not match';
      errorDiv.style.display = 'block';
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
      return;
    }

    try {
      const response = await fetch('/api/auth/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(formData)
      });

      const result = await response.json();

      if (result.success) {
        // Save token
        localStorage.setItem('token', result.data.token);
        
        // Show success message
        successDiv.innerText = 'Account created successfully! Redirecting...';
        successDiv.style.display = 'block';
        
        // Animate button success
        submitBtn.style.background = 'linear-gradient(135deg, #34d399, #4f9cf9)';
        submitBtn.innerHTML = '✓ Account created!';
        
        // Redirect ke projects
        setTimeout(() => {
          window.location.href = '/login'; // ← UBAH INI
        }, 1500);
      } else {
        // Show error message
        let errorText = 'Registration failed';
        if (result.errors) {
          errorText = Object.values(result.errors).flat().join(', ');
        } else if (result.message) {
          errorText = result.message;
        }
        errorDiv.innerText = errorText;
        errorDiv.style.display = 'block';
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      }
    } catch (error) {
      console.error('Error:', error);
      errorDiv.innerText = 'An error occurred. Please try again.';
      errorDiv.style.display = 'block';
      
      // Reset button
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    }
  });

  // Google login
  function handleGoogleLogin() {
    window.location.href = '/auth/google/redirect';
  }
</script>

</body>
</html>
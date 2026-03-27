<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password</title>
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

        /* ── Left: white, space-between sama persis dengan login ── */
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

        /* bottom spacer agar simetris dengan brand di atas */
        .left-bottom { height: 40px; }

        /* ── Right: grey bg, form card putih ── */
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
        .field-input:focus { border-color: var(--border-focus); background: var(--surface); box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }

        .submit-btn {
            width: 100%; padding: 13px;
            background: var(--accent); border: none; border-radius: 10px; color: white;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(59,130,246,0.3);
            display: flex; align-items: center; justify-content: center; gap: 6px; letter-spacing: -0.2px;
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
            <h1 class="tagline">Forgot your<br><span class="highlight">password?</span></h1>
            <p class="tagline-sub">Enter your email address and we'll send you a link to reset your password. Link expires in 60 minutes.</p>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--accent)">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">Fast & Secure</div>
                        <div class="feature-desc">Reset link sent instantly to your email.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--success)">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">60 Minutes Expiry</div>
                        <div class="feature-desc">Link expires in 60 minutes for security.</div>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" stroke="var(--gold)">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>
                    <div>
                        <div class="feature-title">24/7 Support</div>
                        <div class="feature-desc">Contact us if you need any help.</div>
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
                    Remember your password?
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error){{ $error }}<br>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" id="forgotPasswordForm">
                @csrf

                <div class="field">
                    <label class="field-label">Email Address</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </span>
                        <input type="email" name="email" class="field-input"
                               placeholder="you@company.com"
                               value="{{ old('email') }}"
                               required autofocus/>
                    </div>
                </div>

                <button type="submit" id="submit-btn" class="submit-btn">
                    Send reset link
                </button>

                <div class="back-link">
                    <a href="/login">← Back to login</a>
                </div>

            </form>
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

  // Check for saved credentials on page load
  document.addEventListener('DOMContentLoaded', function() {
    const savedEmail = localStorage.getItem('rememberedEmail');
    const rememberCheckbox = document.getElementById('remember');
    
    if (savedEmail && rememberCheckbox) {
      document.getElementById('email').value = savedEmail;
      rememberCheckbox.checked = true;
    }
  });

  // Handle login form submission
  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submit-btn');
    const originalText = submitBtn.innerText;
    const errorDiv = document.getElementById('error-message');
    const successDiv = document.getElementById('success-message');
    const rememberMe = document.getElementById('remember').checked;
    
    // Hide previous messages
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    
    // Show loading state
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Signing in...';
    submitBtn.disabled = true;
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    const formData = {
      email: email,
      password: password,
      remember: rememberMe // Kirim flag remember ke server
    };

    try {
      const response = await fetch('/api/auth/login', {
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
        // Handle "Remember Me" functionality
        if (rememberMe) {
          // Simpan email untuk diisi otomatis next time
          localStorage.setItem('rememberedEmail', email);
          
          // Simpan token dengan expiry yang lebih lama (misal 30 hari)
          // Ini biasanya di-handle oleh server dengan mengirimkan refresh token
          // atau mengatur cookie dengan httpOnly. Untuk contoh ini, kita simpan
          // informasi bahwa user memilih remember me
          localStorage.setItem('rememberMe', 'true');
          
          // Jika ada refresh token dari server, simpan
          if (result.data.refresh_token) {
            localStorage.setItem('refresh_token', result.data.refresh_token);
          }
        } else {
          // Hapus remembered email jika user tidak memilih remember me
          localStorage.removeItem('rememberedEmail');
          localStorage.removeItem('rememberMe');
          localStorage.removeItem('refresh_token');
          
          // Untuk session biasa, kita bisa set token dengan expiry normal
          // Biasanya server akan mengirimkan token dengan masa berlaku lebih pendek
        }
        
        // Save token (access token)
        localStorage.setItem('token', result.data.token);
        
        // Set session expiry berdasarkan remember me
        const expiryTime = rememberMe ? 30 : 1; // 30 hari atau 1 hari
        const expiryDate = new Date();
        expiryDate.setDate(expiryDate.getDate() + expiryTime);
        localStorage.setItem('tokenExpiry', expiryDate.toISOString());
        
        // Show success message
        successDiv.innerText = 'Login successful! Redirecting...';
        successDiv.style.display = 'block';
        
        // Animate button success
        submitBtn.style.background = 'linear-gradient(135deg, #34d399, #4f9cf9)';
        submitBtn.innerHTML = '✓ Welcome back!';
        
        // Redirect to dashboard
        setTimeout(() => {
          window.location.href = '/dashboard';
        }, 1000);
      } else {
        // Show error message
        errorDiv.innerText = result.message || 'Invalid credentials';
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

  // Fungsi untuk mengecek session expiry
  function checkSessionExpiry() {
    const tokenExpiry = localStorage.getItem('tokenExpiry');
    const rememberMe = localStorage.getItem('rememberMe');
    
    if (tokenExpiry) {
      const expiry = new Date(tokenExpiry);
      const now = new Date();
      
      // Jika token expired, logout
      if (now > expiry) {
        localStorage.clear();
        window.location.href = '/login';
      }
    }
  }

  // Cek session expiry ketika halaman dimuat
  checkSessionExpiry();

  // Google login
  function handleGoogleLogin() {
    // Untuk Google login, remember me biasanya di-handle oleh Google
    // Tapi kita bisa menyimpan preferensi
    const rememberMe = document.getElementById('remember').checked;
    if (rememberMe) {
      localStorage.setItem('rememberMe', 'true');
    }
    window.location.href = '/auth/google/redirect';
  }
</script>

</body>
</html>
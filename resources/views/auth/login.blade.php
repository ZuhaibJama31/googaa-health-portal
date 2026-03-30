<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sign In — Googaa Health Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<div class="auth-page">

  <!-- Form panel -->
  <div class="auth-panel">
    <div class="auth-logo">
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
        <circle cx="18" cy="18" r="17" stroke="#4E8B5F" stroke-width="1.5"/>
        <path d="M11 18h5v-6h4v6h5" stroke="#4E8B5F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="auth-logo-text">Googaa Health</span>
    </div>

    <h1 class="auth-title">Welcome back</h1>
    <p class="auth-sub">Sign in to your wellness portal</p>

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="••••••••">
      </div>
      <div class="form-group" style="display:flex;align-items:center;justify-content:space-between;">
        <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:.85rem;">
          <input type="checkbox" name="remember"> Remember me
        </label>
        <a href="{{ route('password.request') }}" class="auth-link" style="font-size:.82rem;">Forgot password?</a>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:.95rem;">
        Sign in →
      </button>
    </form>

    <p style="margin-top:24px;font-size:.84rem;color:var(--text2);text-align:center;">
      Don't have an account? <a href="{{ route('register') }}" class="auth-link">Request access</a>
    </p>

    <p style="margin-top:40px;font-size:.72rem;color:var(--text2);text-align:center;border-top:1px solid var(--border);padding-top:20px;">
      Your health data is encrypted and protected.<br>We never share your information.
    </p>
  </div>

  <!-- Visual panel -->
  <div class="auth-visual">
    <svg class="auth-visual-circles" viewBox="0 0 800 700" preserveAspectRatio="xMidYMid slice">
      <circle cx="200" cy="150" r="300" fill="none" stroke="rgba(168,197,160,.12)" stroke-width="1"/>
      <circle cx="200" cy="150" r="220" fill="none" stroke="rgba(168,197,160,.1)" stroke-width="1"/>
      <circle cx="600" cy="550" r="280" fill="none" stroke="rgba(78,139,95,.1)" stroke-width="1"/>
      <circle cx="650" cy="100" r="180" fill="rgba(78,139,95,.04)"/>
      <circle cx="100" cy="600" r="200" fill="rgba(168,197,160,.05)"/>
    </svg>
    <div class="auth-visual-inner">
      <h2>"Your health is<br><em>your wealth</em>"</h2>
      <p style="margin-top:20px;font-size:.9rem;color:rgba(255,255,255,.3);">Holistic wellness, tracked with care.</p>

      <div style="display:flex;gap:32px;margin-top:56px;justify-content:center;">
        <div style="text-align:center;">
          <div style="font-family:'DM Serif Display',serif;font-size:2rem;color:rgba(168,197,160,.7);">1,200+</div>
          <div style="font-size:.72rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Active clients</div>
        </div>
        <div style="text-align:center;">
          <div style="font-family:'DM Serif Display',serif;font-size:2rem;color:rgba(168,197,160,.7);">98%</div>
          <div style="font-size:.72rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Satisfaction</div>
        </div>
        <div style="text-align:center;">
          <div style="font-family:'DM Serif Display',serif;font-size:2rem;color:rgba(168,197,160,.7);">12yr</div>
          <div style="font-size:.72rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Of excellence</div>
        </div>
      </div>
    </div>
  </div>

</div>
</body>
</html>

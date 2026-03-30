<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Request Access — Googaa Health Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<div class="auth-page">

  <div class="auth-panel" style="width:520px;padding:52px 48px;overflow-y:auto;">
    <div class="auth-logo">
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
        <circle cx="18" cy="18" r="17" stroke="#4E8B5F" stroke-width="1.5"/>
        <path d="M11 18h5v-6h4v6h5" stroke="#4E8B5F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="auth-logo-text">Googaa Health</span>
    </div>

    <h1 class="auth-title">Join the centre</h1>
    <p class="auth-sub">Create your client account to access the wellness portal</p>

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div class="form-group" style="grid-column:1/-1;">
          <label>Full name *</label>
          <input type="text" name="name" value="{{ old('name') }}" required placeholder="Sophie Martin">
          @error('name')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>

        <div class="form-group" style="grid-column:1/-1;">
          <label>Email address *</label>
          <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
          @error('email')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+33 6 00 00 00 00">
        </div>

        <div class="form-group">
          <label>Date of birth</label>
          <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>

        <div class="form-group" style="grid-column:1/-1;">
          <label>Gender</label>
          <select name="gender">
            <option value="">Prefer not to say</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="non_binary">Non-binary</option>
            <option value="prefer_not">Prefer not to say</option>
          </select>
        </div>

        <div class="form-group">
          <label>Password *</label>
          <input type="password" name="password" required placeholder="Min 8 characters">
          @error('password')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label>Confirm password *</label>
          <input type="password" name="password_confirmation" required placeholder="Repeat password">
        </div>

        <div class="form-group" style="grid-column:1/-1;display:flex;align-items:flex-start;gap:10px;margin-bottom:0;">
          <input type="checkbox" name="terms" id="terms" required style="width:auto;margin-top:2px;">
          <label for="terms" style="text-transform:none;letter-spacing:0;font-size:.84rem;margin:0;line-height:1.5;">
            I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>. I consent to my health data being stored securely.
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;margin-top:20px;">
        Create my account →
      </button>
    </form>

    <p style="margin-top:20px;font-size:.84rem;color:var(--text2);text-align:center;">
      Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a>
    </p>
  </div>

  <div class="auth-visual">
    <svg class="auth-visual-circles" viewBox="0 0 800 700" preserveAspectRatio="xMidYMid slice">
      <circle cx="200" cy="150" r="300" fill="none" stroke="rgba(168,197,160,.12)" stroke-width="1"/>
      <circle cx="600" cy="550" r="280" fill="none" stroke="rgba(78,139,95,.1)" stroke-width="1"/>
      <circle cx="650" cy="100" r="180" fill="rgba(78,139,95,.04)"/>
    </svg>
    <div class="auth-visual-inner">
      <h2>"Start your<br><em>wellness journey</em><br>today"</h2>
      <p style="margin-top:20px;font-size:.9rem;color:rgba(255,255,255,.3);">Join 1,200+ members already on their path to better health.</p>
    </div>
  </div>
</div>
</body>
</html>

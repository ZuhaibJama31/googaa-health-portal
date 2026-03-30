{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Reset Password — Googaa Health Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<div class="auth-page">
  <div class="auth-panel">
    <div class="auth-logo">
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
        <circle cx="18" cy="18" r="17" stroke="#4E8B5F" stroke-width="1.5"/>
        <path d="M11 18h5v-6h4v6h5" stroke="#4E8B5F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="auth-logo-text">Googaa Health</span>
    </div>

    <h1 class="auth-title">Forgot password?</h1>
    <p class="auth-sub">Enter your email and we'll send a reset link.</p>

    @if(session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
        Send reset link →
      </button>
    </form>

    <p style="margin-top:24px;font-size:.84rem;color:var(--text2);text-align:center;">
      <a href="{{ route('login') }}" class="auth-link">← Back to sign in</a>
    </p>
  </div>

  <div class="auth-visual">
    <svg class="auth-visual-circles" viewBox="0 0 800 700" preserveAspectRatio="xMidYMid slice">
      <circle cx="400" cy="350" r="320" fill="none" stroke="rgba(168,197,160,.1)" stroke-width="1"/>
      <circle cx="400" cy="350" r="220" fill="none" stroke="rgba(78,139,95,.08)" stroke-width="1"/>
      <circle cx="200" cy="200" r="180" fill="rgba(78,139,95,.04)"/>
    </svg>
    <div class="auth-visual-inner">
      <h2>"Your wellness<br><em>journey awaits</em>"</h2>
    </div>
  </div>
</div>
</body>
</html>

{{-- resources/views/errors/404.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page Not Found — Googaa Health</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--bg);">
  <div style="text-align:center;max-width:420px;padding:40px 24px;">
    <div style="font-family:var(--serif);font-size:6rem;color:var(--accent);line-height:1;margin-bottom:8px;">404</div>
    <h1 style="font-family:var(--serif);font-size:1.8rem;margin-bottom:12px;">Page <em>not found</em></h1>
    <p style="color:var(--text2);margin-bottom:28px;line-height:1.6;">The page you're looking for doesn't exist or has been moved.</p>
    <div style="display:flex;gap:12px;justify-content:center;">
      @auth
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}" class="btn btn-primary">Go to dashboard</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary">Sign in</a>
      @endauth
      <a href="javascript:history.back()" class="btn btn-outline">Go back</a>
    </div>
  </div>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Googaa Health') }} — @yield('title', 'Portal')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
  @stack('styles')
</head>
<body class="role-{{ auth()->user()->role ?? 'guest' }}">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-mark">
        <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
          <circle cx="16" cy="16" r="15" stroke="var(--accent)" stroke-width="1.5"/>
          <path d="M10 16h4v-5h4v5h4" stroke="var(--accent)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="brand-text">
        <span class="brand-name">Googaa</span>
        <span class="brand-sub">Health &amp; Wellness</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <span class="nav-icon">⊞</span> Dashboard
        </a>
        <a href="{{ route('admin.clients') }}" class="nav-item {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
          <span class="nav-icon">◎</span> Clients
        </a>
        <a href="{{ route('admin.appointments') }}" class="nav-item {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
          <span class="nav-icon">◷</span> Appointments
        </a>
        <a href="{{ route('admin.programs') }}" class="nav-item {{ request()->routeIs('admin.programs*') ? 'active' : '' }}">
          <span class="nav-icon">❋</span> Programs
        </a>
        <div class="nav-section-label">Management</div>
        <a href="{{ route('admin.staff') }}" class="nav-item {{ request()->routeIs('admin.staff') ? 'active' : '' }}">
          <span class="nav-icon">◈</span> Staff
        </a>
        <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
          <span class="nav-icon">◉</span> Reports
        </a>
        <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
          <span class="nav-icon">◌</span> Settings
        </a>
      @else
        <a href="{{ route('client.dashboard') }}" class="nav-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
          <span class="nav-icon">⊞</span> My Dashboard
        </a>
        <a href="{{ route('client.appointments') }}" class="nav-item {{ request()->routeIs('client.appointments*') ? 'active' : '' }}">
          <span class="nav-icon">◷</span> Appointments
        </a>
        <a href="{{ route('client.programs') }}" class="nav-item {{ request()->routeIs('client.programs*') ? 'active' : '' }}">
          <span class="nav-icon">❋</span> My Programs
        </a>
        <a href="{{ route('client.health') }}" class="nav-item {{ request()->routeIs('client.health*') ? 'active' : '' }}">
          <span class="nav-icon">◉</span> Health Record
        </a>
        <div class="nav-section-label">Personal</div>
        <a href="{{ route('client.profile') }}" class="nav-item {{ request()->routeIs('client.profile*') ? 'active' : '' }}">
          <span class="nav-icon">◎</span> Profile
        </a>
        <a href="{{ route('client.billing') }}" class="nav-item {{ request()->routeIs('client.billing*') ? 'active' : '' }}">
          <span class="nav-icon">◌</span> Billing
        </a>
      @endif
    </nav>

    <div class="sidebar-footer">
      <div class="user-pill">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
        <div class="user-info">
          <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
          <span class="user-role">{{ ucfirst(auth()->user()->role ?? 'client') }}</span>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn" title="Sign out">↗</button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <main class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
        <div class="page-breadcrumb">
          <span class="breadcrumb-section">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Client' }}</span>
          <span class="breadcrumb-sep">›</span>
          <span class="breadcrumb-page">@yield('title', 'Dashboard')</span>
        </div>
      </div>
      <div class="topbar-right">
        <div class="topbar-date">{{ now()->format('l, d M Y') }}</div>
        <button class="notif-btn" title="Notifications">
          🔔 <span class="notif-badge">3</span>
        </button>
      </div>
    </header>

    <div class="page-body">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
      @endif
      @yield('content')
    </div>
  </main>

  <script src="{{ asset('js/portal.js') }}"></script>
  @stack('scripts')
</body>
</html>

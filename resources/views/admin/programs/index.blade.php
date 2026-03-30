@extends('layouts.app')
@section('title', 'Programs')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">Wellness <em>programs</em></h1>
    <p class="page-subtitle">Manage centre programs and client enrolments</p>
  </div>
  <a href="{{ route('admin.programs.create') }}" class="btn btn-primary">+ New program</a>
</div>

<div class="two-col">
  @forelse($programs ?? [] as $prog)
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">{{ $prog->name }}</div>
        <div style="font-size:.78rem;color:var(--text2);margin-top:2px;">{{ $prog->category }} · {{ $prog->duration_weeks }} weeks</div>
      </div>
      <div style="display:flex;gap:6px;align-items:center;">
        @if($prog->is_active)<span class="badge badge-green">Active</span>@else<span class="badge badge-gray">Paused</span>@endif
        <a href="{{ route('admin.programs.show', $prog->id) }}" class="btn btn-outline btn-sm">Manage</a>
      </div>
    </div>
    <div class="card-body">
      <p style="font-size:.86rem;color:var(--text2);margin-bottom:16px;">{{ $prog->description }}</p>
      <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:6px;">
        <span>Capacity</span>
        <span style="font-weight:500;">{{ $prog->clients_count ?? 0 }} / {{ $prog->max_clients }}</span>
      </div>
      <div class="progress-bar" style="margin-bottom:16px;">
        <div class="progress-fill teal" style="width:{{ $prog->max_clients > 0 ? round(($prog->clients_count??0)/$prog->max_clients*100) : 0 }}%"></div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <div style="font-family:var(--serif);font-size:1.2rem;">€{{ number_format($prog->price, 2) }}</div>
        <a href="{{ route('admin.programs.show', $prog->id) }}" class="btn btn-outline btn-sm">View clients →</a>
      </div>
    </div>
  </div>
  @empty
  <div class="card" style="grid-column:1/-1;">
    <div class="card-body" style="text-align:center;padding:60px;">
      <div style="font-size:2rem;margin-bottom:12px;">❋</div>
      <p style="color:var(--text2);">No programs yet. <a href="{{ route('admin.programs.create') }}" class="auth-link">Create the first one →</a></p>
    </div>
  </div>
  @endforelse
</div>

@if(request()->routeIs('admin.programs.create') || request()->routeIs('admin.programs.show'))
  {{-- form handled in sub-views --}}
@endif
@endsection

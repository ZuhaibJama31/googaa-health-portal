@extends('layouts.app')
@section('title', 'My Programs')

@section('content')
<div class="page-header">
  <h1 class="page-title">My <em>programs</em></h1>
  <p class="page-subtitle">Your enrolled wellness programs and progress</p>
</div>

@forelse($programs ?? [] as $prog)
<div class="card" style="margin-bottom:20px;">
  <div class="card-header">
    <div>
      <div class="card-title">{{ $prog->name }}</div>
      <div style="font-size:.78rem;color:var(--text2);margin-top:2px;">
        {{ ucfirst($prog->category) }} · {{ $prog->duration_weeks }} weeks ·
        Started {{ optional($prog->pivot->start_date)->format('d M Y') ?? '—' }}
      </div>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      @php $s = $prog->pivot->status; @endphp
      <span class="badge badge-{{ $s==='active'?'green':($s==='completed'?'teal':'gray') }}">{{ ucfirst($s) }}</span>
      @if($s==='active')
      <form method="POST" action="{{ route('client.programs.log', $prog->id) }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-sm">Log session</button>
      </form>
      @endif
    </div>
  </div>
  <div class="card-body">
    <p style="font-size:.88rem;color:var(--text2);margin-bottom:20px;line-height:1.6;">{{ $prog->description }}</p>

    <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:6px;">
      <span>Overall progress</span>
      <span style="font-weight:500;">{{ $prog->pivot->progress_pct }}%</span>
    </div>
    <div class="progress-bar" style="height:10px;margin-bottom:20px;">
      <div class="progress-fill" style="width:{{ $prog->pivot->progress_pct }}%"></div>
    </div>

    <div class="three-col" style="gap:12px;">
      <div style="background:var(--bg);border-radius:10px;padding:14px;text-align:center;">
        <div style="font-family:var(--serif);font-size:1.4rem;">{{ $prog->duration_weeks }}</div>
        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text2);">Total weeks</div>
      </div>
      <div style="background:var(--bg);border-radius:10px;padding:14px;text-align:center;">
        <div style="font-family:var(--serif);font-size:1.4rem;">
          {{ round($prog->pivot->progress_pct / 100 * $prog->duration_weeks) }}
        </div>
        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text2);">Weeks done</div>
      </div>
      <div style="background:var(--bg);border-radius:10px;padding:14px;text-align:center;">
        <div style="font-family:var(--serif);font-size:1.4rem;">
          {{ $prog->duration_weeks - round($prog->pivot->progress_pct / 100 * $prog->duration_weeks) }}
        </div>
        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text2);">Weeks left</div>
      </div>
    </div>
  </div>
</div>
@empty
<div class="card">
  <div class="card-body" style="text-align:center;padding:60px;color:var(--text2);">
    <div style="font-size:2.5rem;margin-bottom:12px;">❋</div>
    <p>You are not enrolled in any programs yet.</p>
    <p style="font-size:.84rem;margin-top:8px;">Contact the centre to get started on your wellness journey.</p>
  </div>
</div>
@endforelse
@endsection

@extends('layouts.app')
@section('title', 'Health Record')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">My <em>health record</em></h1>
    <p class="page-subtitle">Track your vitals and wellness metrics over time</p>
  </div>
  <button onclick="document.getElementById('log-modal').style.display='flex'" class="btn btn-primary">+ Log today</button>
</div>

<!-- Summary cards -->
@php $latest = $metrics->first(); @endphp
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card">
    <span class="stat-icon">⚖</span>
    <div class="stat-label">Current weight</div>
    <div class="stat-value">{{ $latest->weight_kg ?? '—' }}<span style="font-size:1rem;">kg</span></div>
    <div class="stat-delta">BMI {{ $latest->bmi ?? '—' }}</div>
  </div>
  <div class="stat-card teal">
    <span class="stat-icon">❤</span>
    <div class="stat-label">Blood pressure</div>
    <div class="stat-value" style="font-size:1.6rem;">{{ $latest->blood_pressure ?? '—' }}</div>
    <div class="stat-delta">mmHg</div>
  </div>
  <div class="stat-card amber">
    <span class="stat-icon">◉</span>
    <div class="stat-label">Resting heart rate</div>
    <div class="stat-value">{{ $latest->resting_hr ?? '—' }}<span style="font-size:1rem;">bpm</span></div>
    <div class="stat-delta">Last logged {{ optional($latest)->recorded_at?->diffForHumans() ?? 'never' }}</div>
  </div>
  <div class="stat-card rose">
    <span class="stat-icon">◌</span>
    <div class="stat-label">Avg sleep</div>
    <div class="stat-value">{{ $avgSleep ?? '—' }}<span style="font-size:1rem;">hrs</span></div>
    <div class="stat-delta">30-day average</div>
  </div>
</div>

<!-- Full metrics history -->
<div class="card">
  <div class="card-header">
    <span class="card-title">Metrics history</span>
    <span style="font-size:.82rem;color:var(--text2);">{{ $metrics->count() }} entries</span>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Weight (kg)</th>
            <th>BMI</th>
            <th>Blood pressure</th>
            <th>Heart rate</th>
            <th>Sleep (h)</th>
            <th>Energy</th>
            <th>Mood</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          @forelse($metrics as $m)
          <tr>
            <td style="font-weight:500;white-space:nowrap;">{{ $m->recorded_at->format('d M Y') }}</td>
            <td>{{ $m->weight_kg ?? '—' }}</td>
            <td>
              @if($m->bmi)
                <span class="badge badge-{{ $m->bmi < 18.5 ? 'amber' : ($m->bmi <= 24.9 ? 'green' : ($m->bmi <= 29.9 ? 'amber' : 'rose')) }}">{{ $m->bmi }}</span>
              @else —
              @endif
            </td>
            <td>{{ $m->blood_pressure ?? '—' }}</td>
            <td>{{ $m->resting_hr ? $m->resting_hr.' bpm' : '—' }}</td>
            <td>{{ $m->sleep_hours ?? '—' }}</td>
            <td>
              @if($m->energy_level)
                <div style="display:flex;gap:2px;">
                  @for($i=1;$i<=10;$i++)
                    <div style="width:6px;height:14px;border-radius:2px;background:{{ $i<=$m->energy_level ? 'var(--accent)' : 'var(--bg2)' }};"></div>
                  @endfor
                </div>
              @else —
              @endif
            </td>
            <td>{{ $m->mood_score ? $m->mood_score.'/10' : '—' }}</td>
            <td style="font-size:.8rem;color:var(--text2);max-width:160px;">{{ $m->notes ?? '' }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="9" style="text-align:center;padding:40px;color:var(--text2);">
              No metrics logged yet. <button onclick="document.getElementById('log-modal').style.display='flex'" class="auth-link" style="background:none;border:none;cursor:pointer;">Log your first entry →</button>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Log metrics modal -->
<div id="log-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:480px;box-shadow:var(--shadow-md);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
      <h2 style="font-family:var(--serif);font-size:1.3rem;">Log health metrics</h2>
      <button onclick="document.getElementById('log-modal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--text2);">✕</button>
    </div>
    <form method="POST" action="{{ route('client.health.store') }}">
      @csrf
      <div class="form-group">
        <label>Date *</label>
        <input type="date" name="recorded_at" required value="{{ today()->format('Y-m-d') }}">
      </div>
      <div class="two-col">
        <div class="form-group">
          <label>Weight (kg)</label>
          <input type="number" id="weight_kg" name="weight_kg" step="0.1" placeholder="72.5">
        </div>
        <div class="form-group">
          <label>Height (cm)</label>
          <input type="number" id="height_cm" name="height_cm" step="0.1" placeholder="170">
        </div>
      </div>
      <div class="form-group">
        <label>BMI (auto-calculated)</label>
        <input type="number" id="bmi" name="bmi" step="0.1" placeholder="—" readonly style="background:var(--bg);">
      </div>
      <div class="two-col">
        <div class="form-group">
          <label>Blood pressure</label>
          <input type="text" name="blood_pressure" placeholder="120/80">
        </div>
        <div class="form-group">
          <label>Resting HR (bpm)</label>
          <input type="number" name="resting_hr" placeholder="62">
        </div>
      </div>
      <div class="two-col">
        <div class="form-group">
          <label>Sleep (hours)</label>
          <input type="number" name="sleep_hours" step="0.5" placeholder="7.5">
        </div>
        <div class="form-group">
          <label>Energy level (1–10)</label>
          <input type="number" name="energy_level" min="1" max="10" placeholder="7">
        </div>
      </div>
      <div class="form-group">
        <label>Mood score (1–10)</label>
        <input type="number" name="mood_score" min="1" max="10" placeholder="7">
      </div>
      <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" placeholder="How are you feeling today?"></textarea>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Save entry</button>
        <button type="button" onclick="document.getElementById('log-modal').style.display='none'" class="btn btn-outline">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection

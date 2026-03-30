@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')

<div class="page-header">
  <h1 class="page-title">Hello, <em>{{ auth()->user()->name ?? 'Sophie' }}</em></h1>
  <p class="page-subtitle">Your wellness journey continues — keep up the great work!</p>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <span class="stat-icon">◷</span>
    <div class="stat-label">Next appointment</div>
    <div class="stat-value" style="font-size:1.5rem;">{{ $nextAppt ?? 'Today 10:30' }}</div>
    <div class="stat-delta">Nutrition consult</div>
  </div>
  <div class="stat-card teal">
    <span class="stat-icon">❋</span>
    <div class="stat-label">Program progress</div>
    <div class="stat-value">{{ $progress ?? '68' }}<span style="font-size:1.2rem;">%</span></div>
    <div class="stat-delta">Weight management</div>
  </div>
  <div class="stat-card amber">
    <span class="stat-icon">◉</span>
    <div class="stat-label">Sessions this month</div>
    <div class="stat-value">{{ $sessions ?? 7 }}</div>
    <div class="stat-delta">Goal: 12 sessions</div>
  </div>
  <div class="stat-card rose">
    <span class="stat-icon">◌</span>
    <div class="stat-label">Wellness score</div>
    <div class="stat-value">{{ $wellnessScore ?? 74 }}</div>
    <div class="stat-delta">↑ 6 pts this month</div>
  </div>
</div>

<div class="two-col" style="margin-bottom:20px;">

  <!-- Upcoming appointments -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Upcoming appointments</span>
      <a href="{{ route('client.appointments') }}" class="btn btn-outline btn-sm">Book new</a>
    </div>
    <div class="card-body">

      <!-- Calendar strip -->
      <div class="cal-strip" style="margin-bottom:20px;">
        @foreach(collect(range(0,6))->map(fn($d)=>now()->addDays($d)) as $day)
        <div class="cal-day {{ $day->isToday() ? 'active' : '' }}">
          <div class="day-name">{{ $day->format('D') }}</div>
          <div class="day-num">{{ $day->format('d') }}</div>
        </div>
        @endforeach
      </div>

      <div class="appt-list">
        @foreach($appointments ?? [
          ['time'=>'10:30','name'=>'Nutrition consult','with'=>'Dr. Abe','color'=>''],
          ['time'=>'14:00','name'=>'Yoga session','with'=>'Instructor Nora','color'=>'amber'],
          ['time'=>'16:30','name'=>'Check-in call','with'=>'Care team','color'=>'teal'],
        ] as $appt)
        <div class="appt-item {{ $appt['color'] }}">
          <div class="appt-time">{{ $appt['time'] }}</div>
          <div class="appt-info">
            <div class="appt-name">{{ $appt['name'] }}</div>
            <div class="appt-type">with {{ $appt['with'] }}</div>
          </div>
          <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-end;">
            <span class="badge badge-green">Confirmed</span>
            <button class="btn btn-outline btn-sm" style="font-size:.7rem;padding:3px 8px;">Cancel</button>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Wellness score -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <div class="card">
      <div class="card-header">
        <span class="card-title">Wellness overview</span>
        <a href="{{ route('client.health') }}" class="btn btn-outline btn-sm">Full record</a>
      </div>
      <div class="card-body">
        <div class="wellness-score-wrap" style="margin-bottom:24px;">
          <div class="score-circle">
            <span class="score-num">74</span>
            <span class="score-lbl">/100</span>
          </div>
          <div class="score-detail">
            <div style="font-weight:500;margin-bottom:4px;">Good — improving</div>
            <div style="font-size:.82rem;color:var(--text2);">Your score has risen 6 points over the last 30 days. Focus on sleep and hydration to reach 80+.</div>
          </div>
        </div>

        @foreach([
          ['label'=>'Nutrition','val'=>82,'color'=>''],
          ['label'=>'Activity','val'=>68,'color'=>'teal'],
          ['label'=>'Sleep','val'=>58,'color'=>'amber'],
          ['label'=>'Mental','val'=>75,'color'=>''],
        ] as $cat)
        <div class="score-bar-row">
          <div class="score-bar-label">{{ $cat['label'] }}</div>
          <div class="score-bar-wrap">
            <div class="progress-bar">
              <div class="progress-fill {{ $cat['color'] }}" style="width:{{ $cat['val'] }}%"></div>
            </div>
          </div>
          <div style="width:32px;text-align:right;font-size:.78rem;color:var(--text2);">{{ $cat['val'] }}</div>
        </div>
        @endforeach
      </div>
    </div>

    <!-- My program -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Current program</span>
        <span class="badge badge-green">Active</span>
      </div>
      <div class="card-body">
        <div style="font-family:var(--serif);font-size:1.2rem;margin-bottom:4px;">Weight Management 12-Week</div>
        <div style="font-size:.82rem;color:var(--text2);margin-bottom:16px;">Week 8 of 12 · Led by Dr. Abe &amp; Instructor Nora</div>
        <div class="progress-bar" style="height:8px;margin-bottom:8px;">
          <div class="progress-fill" style="width:68%"></div>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:.78rem;color:var(--text2);">
          <span>68% complete</span>
          <span>4 weeks remaining</span>
        </div>
        <div style="margin-top:18px;display:flex;gap:10px;">
          <a href="{{ route('client.programs') }}" class="btn btn-primary btn-sm">Program details</a>
          <button class="btn btn-outline btn-sm">Log today</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Health metrics table -->
<div class="card">
  <div class="card-header">
    <span class="card-title">Recent health metrics</span>
    <a href="{{ route('client.health') }}" class="btn btn-outline btn-sm">Add entry</a>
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
            <th>Resting HR</th>
            <th>Sleep (hrs)</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          @foreach($metrics as $m)
          <tr>
            <td style="font-weight:500;">{{ $m['recorded_at']->format('d M Y')}}</td>
            <td>{{ $m['weight_kg'] }}</td>
            <td>
              <span class="badge badge-green">{{ $m['bmi'] }}</span>
            </td>
            <td>{{ $m['blood_pressure'] }}</td>
            <td>{{ $m['resting_hr'] }} bpm</td>
            <td>{{ $m['sleep_hours'] }}</td>
            <td style="color:var(--text2);font-size:.82rem;">{{ $m['note'] }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection

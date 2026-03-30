@extends('layouts.app')
@section('title', 'My Appointments')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">My <em>appointments</em></h1>
    <p class="page-subtitle">Manage and schedule your wellness sessions</p>
  </div>
  <button onclick="document.getElementById('book-modal').style.display='flex'" class="btn btn-primary">+ Book session</button>
</div>

<!-- Calendar strip -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:16px 20px;">
    <div class="cal-strip">
      @foreach(collect(range(0,13))->map(fn($d)=>now()->addDays($d)) as $day)
      <div class="cal-day {{ $day->isToday() ? 'active' : '' }}">
        <div class="day-name">{{ $day->format('D') }}</div>
        <div class="day-num">{{ $day->format('d') }}</div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="two-col">

  <!-- Upcoming -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Upcoming</span>
      <span class="badge badge-teal">{{ $upcoming->count() ?? 0 }}</span>
    </div>
    <div class="card-body">
      <div class="appt-list">
        @forelse($upcoming ?? [] as $appt)
        <div class="appt-item {{ ['','teal','amber'][($appt->id)%3] }}">
          <div style="text-align:center;min-width:52px;">
            <div class="appt-time">{{ $appt->scheduled_at->format('H:i') }}</div>
            <div style="font-size:.68rem;color:var(--text2);">{{ $appt->scheduled_at->format('d M') }}</div>
          </div>
          <div class="appt-info">
            <div class="appt-name">{{ $appt->type }}</div>
            <div class="appt-type">with {{ $appt->practitioner->name ?? '—' }} · {{ $appt->duration_minutes }}min</div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
            <span class="badge badge-{{ $appt->status==='confirmed'?'green':'amber' }}">{{ ucfirst($appt->status) }}</span>
            <form method="POST" action="{{ route('client.appointments.cancel', $appt->id) }}">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-outline btn-sm" style="font-size:.72rem;" data-confirm="Cancel this appointment?">Cancel</button>
            </form>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:40px 0;color:var(--text2);">
          <div style="font-size:2rem;margin-bottom:8px;">◷</div>
          No upcoming appointments.<br>
          <button onclick="document.getElementById('book-modal').style.display='flex'" class="auth-link" style="background:none;border:none;cursor:pointer;font-size:.9rem;margin-top:8px;">Book a session →</button>
        </div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Past appointments -->
  <div class="card">
    <div class="card-header"><span class="card-title">History</span></div>
    <div class="card-body" style="padding:0;">
      <table>
        <thead><tr><th>Date</th><th>Session</th><th>Practitioner</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($past ?? [] as $appt)
          <tr>
            <td style="font-size:.82rem;">{{ $appt->scheduled_at->format('d M Y') }}</td>
            <td style="font-size:.85rem;font-weight:500;">{{ $appt->type }}</td>
            <td style="font-size:.82rem;color:var(--text2);">{{ $appt->practitioner->name ?? '—' }}</td>
            <td>
              @php $bc=['completed'=>'green','cancelled'=>'gray','no_show'=>'rose'][$appt->status]??'gray'; @endphp
              <span class="badge badge-{{ $bc }}">{{ ucfirst(str_replace('_',' ',$appt->status)) }}</span>
            </td>
          </tr>
          @empty
          <tr><td colspan="4" style="color:var(--text2);font-size:.85rem;padding:20px;">No past appointments.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Booking modal -->
<div id="book-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:440px;box-shadow:var(--shadow-md);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
      <h2 style="font-family:var(--serif);font-size:1.3rem;">Request appointment</h2>
      <button onclick="document.getElementById('book-modal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--text2);">✕</button>
    </div>
    <form method="POST" action="{{ route('client.appointments.store') }}">
      @csrf
      <div class="form-group">
        <label>Session type</label>
        <select name="type" required>
          @foreach(['Nutrition consult','Yoga session','Mental wellness','Physiotherapy','Cardio assessment','Check-in call'] as $t)
            <option>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Preferred practitioner</label>
        <select name="practitioner_id">
          <option value="">No preference</option>
          @foreach($staff ?? [] as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Preferred date & time</label>
        <input type="datetime-local" name="scheduled_at" required min="{{ now()->addHours(24)->format('Y-m-d\TH:i') }}">
      </div>
      <div class="form-group">
        <label>Notes (optional)</label>
        <textarea name="notes" placeholder="Anything you'd like us to know…"></textarea>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Request booking</button>
        <button type="button" onclick="document.getElementById('book-modal').style.display='none'" class="btn btn-outline">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection

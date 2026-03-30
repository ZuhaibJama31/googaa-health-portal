@extends('layouts.app')
@section('title', 'Appointments')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">Appointment <em>manager</em></h1>
    <p class="page-subtitle">Schedule and manage all centre appointments</p>
  </div>
  <button onclick="document.getElementById('book-modal').style.display='flex'" class="btn btn-primary">+ Book appointment</button>
</div>

<!-- Week strip -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:16px 20px;">
    <div class="cal-strip">
      @foreach(collect(range(-1,12))->map(fn($d)=>now()->startOfWeek()->addDays($d)) as $day)
      <a href="?date={{ $day->format('Y-m-d') }}" class="cal-day {{ $day->format('Y-m-d')===request('date',today()->format('Y-m-d')) ? 'active' : '' }}" style="text-decoration:none;color:inherit;">
        <div class="day-name">{{ $day->format('D') }}</div>
        <div class="day-num">{{ $day->format('d') }}</div>
      </a>
      @endforeach
    </div>
  </div>
</div>

<div class="two-col">

  <!-- Schedule for selected day -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">{{ \Carbon\Carbon::parse(request('date', today()))->format('l, d F') }}</span>
      <span class="badge badge-teal">{{ $appointments->count() }} appointments</span>
    </div>
    <div class="card-body">
      <div class="appt-list">
        @forelse($appointments ?? [] as $appt)
        <div class="appt-item {{ ['','teal','amber'][($appt->id)%3] }}">
          <div style="text-align:center;min-width:52px;">
            <div class="appt-time">{{ $appt->scheduled_at->format('H:i') }}</div>
            <div style="font-size:.68rem;color:var(--text2);">{{ $appt->duration_minutes }}min</div>
          </div>
          <div class="appt-info">
            <div class="appt-name">{{ $appt->client->name ?? '—' }}</div>
            <div class="appt-type">{{ $appt->type }} · {{ $appt->practitioner->name ?? '—' }}</div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
            @php $bc=['confirmed'=>'green','pending'=>'amber','completed'=>'teal','cancelled'=>'gray','no_show'=>'rose'][$appt->status]??'gray'; @endphp
            <span class="badge badge-{{ $bc }}">{{ ucfirst(str_replace('_',' ',$appt->status)) }}</span>
            <div style="display:flex;gap:4px;">
              <form method="POST" action="{{ route('admin.appointments.update',$appt->id) }}">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="confirmed">
                <button class="btn btn-outline btn-sm" style="font-size:.7rem;padding:3px 7px;">✓</button>
              </form>
              <form method="POST" action="{{ route('admin.appointments.destroy',$appt->id) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm" style="background:#FAEAEA;color:#8A2A2A;border:none;font-size:.7rem;padding:3px 7px;" data-confirm="Cancel this appointment?">✕</button>
              </form>
            </div>
          </div>
        </div>
        @empty
        <div style="text-align:center;padding:40px 0;color:var(--text2);">
          <div style="font-size:2rem;margin-bottom:8px;">◷</div>
          No appointments scheduled for this day.
        </div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Upcoming + stats -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <div class="stats-grid" style="grid-template-columns:1fr 1fr;margin-bottom:0;">
      <div class="stat-card">
        <div class="stat-label">This week</div>
        <div class="stat-value">{{ $weekCount ?? 42 }}</div>
        <div class="stat-delta">appointments</div>
      </div>
      <div class="stat-card teal">
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $pendingCount ?? 7 }}</div>
        <div class="stat-delta">need confirmation</div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">Upcoming (all)</span></div>
      <div class="card-body" style="padding:0;">
        <table>
          <thead><tr><th>Client</th><th>Type</th><th>Date & time</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($upcoming ?? [] as $appt)
            <tr>
              <td style="font-weight:500;font-size:.86rem;">{{ $appt->client->name ?? '—' }}</td>
              <td><span class="badge badge-teal">{{ $appt->type }}</span></td>
              <td style="font-size:.82rem;">{{ $appt->scheduled_at->format('d M, H:i') }}</td>
              <td>
                @php $bc=['confirmed'=>'green','pending'=>'amber','cancelled'=>'gray'][$appt->status]??'gray'; @endphp
                <span class="badge badge-{{ $bc }}">{{ ucfirst($appt->status) }}</span>
              </td>
            </tr>
            @empty
            <tr><td colspan="4" style="color:var(--text2);padding:20px;font-size:.85rem;">No upcoming appointments.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Book appointment modal -->
<div id="book-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:480px;box-shadow:var(--shadow-md);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
      <h2 style="font-family:var(--serif);font-size:1.3rem;">Book appointment</h2>
      <button onclick="document.getElementById('book-modal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--text2);">✕</button>
    </div>
    <form method="POST" action="{{ route('admin.appointments.store') }}">
      @csrf
      <div class="form-group">
        <label>Client *</label>
        <select name="client_id" required>
          <option value="">Select client…</option>
          @foreach($clientList ?? [] as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Practitioner *</label>
        <select name="practitioner_id" required>
          <option value="">Select practitioner…</option>
          @foreach($staff ?? [] as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Appointment type *</label>
        <select name="type" required>
          @foreach(['Nutrition consult','Physiotherapy','Yoga session','Mental wellness','Cardio assessment','Check-in','Group session'] as $t)
            <option>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="two-col">
        <div class="form-group">
          <label>Date & time *</label>
          <input type="datetime-local" name="scheduled_at" required value="{{ request('date', today()->format('Y-m-d')) }}T09:00">
        </div>
        <div class="form-group">
          <label>Duration (min)</label>
          <select name="duration_minutes">
            @foreach([30,45,60,90,120] as $d)
              <option {{ $d===60 ? 'selected':'' }}>{{ $d }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" placeholder="Any special notes…"></textarea>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Confirm booking</button>
        <button type="button" onclick="document.getElementById('book-modal').style.display='none'" class="btn btn-outline">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection

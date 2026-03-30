@extends('layouts.app')
@section('title', $client->name)

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title"><em>{{ $client->name }}</em></h1>
    <p class="page-subtitle">Client profile · Joined {{ $client->created_at->format('d F Y') }}</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-outline">Edit</a>
    <form method="POST" action="{{ route('admin.clients.destroy', $client->id) }}">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger btn-sm" data-confirm="Remove {{ $client->name }}?">Remove client</button>
    </form>
  </div>
</div>

<div class="three-col">

  <!-- Left: personal info -->
  <div style="display:flex;flex-direction:column;gap:20px;">
    <div class="card">
      <div class="card-body" style="text-align:center;padding:28px 20px;">
        <div style="width:72px;height:72px;border-radius:50%;background:var(--accent);color:#fff;font-family:var(--serif);font-size:1.8rem;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
          {{ $client->initials }}
        </div>
        <div style="font-family:var(--serif);font-size:1.3rem;">{{ $client->name }}</div>
        <div style="font-size:.82rem;color:var(--text2);margin:4px 0 12px;">{{ $client->email }}</div>
        @if($client->is_active)
          <span class="badge badge-green">Active</span>
        @else
          <span class="badge badge-rose">Inactive</span>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">Details</span></div>
      <div class="card-body" style="padding-top:12px;">
        @foreach([
          ['label'=>'Phone',     'val'=>$client->phone ?? '—'],
          ['label'=>'Age',       'val'=>$client->age ? $client->age.' years' : '—'],
          ['label'=>'Gender',    'val'=>ucfirst(str_replace('_',' ',$client->gender ?? '—'))],
          ['label'=>'Address',   'val'=>$client->address ?? '—'],
          ['label'=>'Emergency', 'val'=>$client->emergency_contact ?? '—'],
        ] as $row)
        <div style="display:flex;gap:12px;padding:9px 0;border-bottom:1px solid var(--bg2);font-size:.86rem;">
          <span style="color:var(--text2);min-width:80px;">{{ $row['label'] }}</span>
          <span>{{ $row['val'] }}</span>
        </div>
        @endforeach
        @if($client->medical_notes)
        <div style="margin-top:14px;">
          <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:var(--text2);margin-bottom:6px;">Medical notes</div>
          <div style="font-size:.85rem;background:var(--bg);padding:10px 12px;border-radius:8px;border-left:3px solid var(--amber);">{{ $client->medical_notes }}</div>
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Middle: appointments + wellness -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <div class="card">
      <div class="card-header">
        <span class="card-title">Upcoming appointments</span>
        <a href="{{ route('admin.appointments') }}?client={{ $client->id }}" class="btn btn-outline btn-sm">Book</a>
      </div>
      <div class="card-body">
        <div class="appt-list">
          @forelse($client->appointments->where('scheduled_at','>=',now())->take(5) as $appt)
          <div class="appt-item {{ ['','teal','amber'][($appt->id)%3] }}">
            <div class="appt-time">{{ $appt->scheduled_at->format('H:i') }}</div>
            <div class="appt-info">
              <div class="appt-name">{{ $appt->type }}</div>
              <div class="appt-type">{{ $appt->scheduled_at->format('d M') }} · {{ optional($appt->practitioner)->name }}</div>
            </div>
            <span class="badge badge-{{ $appt->status==='confirmed' ? 'green' : 'amber' }}">{{ ucfirst($appt->status) }}</span>
          </div>
          @empty
          <p style="color:var(--text2);font-size:.86rem;">No upcoming appointments.</p>
          @endforelse
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">Latest health metrics</span></div>
      <div class="card-body" style="padding:0;">
        <table>
          <thead>
            <tr><th>Date</th><th>Weight</th><th>BMI</th><th>BP</th><th>Sleep</th></tr>
          </thead>
          <tbody>
            @forelse($client->healthMetrics->take(5) as $m)
            <tr>
              <td style="font-size:.82rem;">{{ $m->recorded_at->format('d M') }}</td>
              <td>{{ $m->weight_kg ?? '—' }}</td>
              <td>{{ $m->bmi ?? '—' }}</td>
              <td>{{ $m->blood_pressure ?? '—' }}</td>
              <td>{{ $m->sleep_hours ?? '—' }}h</td>
            </tr>
            @empty
            <tr><td colspan="5" style="color:var(--text2);font-size:.85rem;padding:16px;">No metrics logged yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right: programs + billing -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <div class="card">
      <div class="card-header"><span class="card-title">Programs</span></div>
      <div class="card-body" style="padding-top:12px;">
        @forelse($client->programs as $prog)
        <div style="padding:12px 0;border-bottom:1px solid var(--bg2);">
          <div style="font-weight:500;font-size:.9rem;">{{ $prog->name }}</div>
          <div style="font-size:.78rem;color:var(--text2);margin:3px 0 8px;">{{ ucfirst($prog->pivot->status) }} · Started {{ optional($prog->pivot->start_date)->format('d M Y') ?? '—' }}</div>
          <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $prog->pivot->progress_pct }}%"></div>
          </div>
          <div style="font-size:.72rem;color:var(--text2);margin-top:4px;">{{ $prog->pivot->progress_pct }}% complete</div>
        </div>
        @empty
        <p style="color:var(--text2);font-size:.86rem;">Not enrolled in any program.</p>
        @endforelse
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">Invoices</span></div>
      <div class="card-body" style="padding:0;">
        <table>
          <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($client->invoices->take(5) as $inv)
            <tr>
              <td style="font-size:.82rem;">{{ $inv->invoice_number }}<br><span style="color:var(--text2);">{{ $inv->issued_at->format('d M Y') }}</span></td>
              <td style="font-weight:500;">€{{ number_format($inv->amount,2) }}</td>
              <td>
                @php $bc = ['paid'=>'green','overdue'=>'rose','sent'=>'amber','draft'=>'gray','cancelled'=>'gray'][$inv->status] ?? 'gray'; @endphp
                <span class="badge badge-{{ $bc }}">{{ ucfirst($inv->status) }}</span>
              </td>
            </tr>
            @empty
            <tr><td colspan="3" style="color:var(--text2);font-size:.85rem;padding:16px;">No invoices yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection

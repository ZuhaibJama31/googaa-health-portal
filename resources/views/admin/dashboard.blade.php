@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

<div class="page-header">
  <h1 class="page-title">Good morning, <em>Dr. {{ auth()->user()->name ?? 'Admin' }}</em></h1>
  <p class="page-subtitle">Here's what's happening at the centre today — {{ now()->format('l, d F Y') }}</p>
</div>

<!-- Stats row -->
<div class="stats-grid">
  <div class="stat-card">
    <span class="stat-icon">◎</span>
    <div class="stat-label">Active clients</div>
    <div class="stat-value">{{ $stats['clients'] ?? 248 }}</div>
    <div class="stat-delta">↑ 12 this month</div>
  </div>
  <div class="stat-card teal">
    <span class="stat-icon">◷</span>
    <div class="stat-label">Today's appointments</div>
    <div class="stat-value">{{ $stats['today_appts'] ?? 18 }}</div>
    <div class="stat-delta">3 pending confirmation</div>
  </div>
  <div class="stat-card amber">
    <span class="stat-icon">❋</span>
    <div class="stat-label">Active programs</div>
    <div class="stat-value">{{ $stats['programs'] ?? 9 }}</div>
    <div class="stat-delta">↑ 2 new this week</div>
  </div>
  <div class="stat-card rose">
    <span class="stat-icon">◌</span>
    <div class="stat-label">Monthly revenue</div>
    <div class="stat-value">€{{ number_format($stats['revenue'] ?? 28400) }}</div>
    <div class="stat-delta">↑ 8.2% vs last month</div>
  </div>
</div>

<!-- Middle section -->
<div class="three-col" style="margin-bottom:20px;">

  <!-- Today's appointments -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Today's schedule</span>
      <a href="{{ route('admin.appointments') }}" class="btn btn-outline btn-sm">View all</a>
    </div>
    <div class="card-body">
      <div class="appt-list">
        @foreach($appointments ?? [
          ['time'=>'09:00','name'=>'Sophie Martin','type'=>'Nutrition consult','color'=>''],
          ['time'=>'10:30','name'=>'James Osei','type'=>'Physiotherapy','color'=>'teal'],
          ['time'=>'11:15','name'=>'Amira Khalil','type'=>'Yoga session','color'=>'amber'],
          ['time'=>'14:00','name'=>'Leo Vance','type'=>'Mental wellness','color'=>''],
          ['time'=>'15:30','name'=>'Clara Dupont','type'=>'Cardio assessment','color'=>'teal'],
        ] as $appt)
        <div class="appt-item {{ $appt['color'] ?? '' }}">
          <div class="appt-time">{{ $appt['time'] }}</div>
          <div class="appt-info">
            <div class="appt-name">{{ $appt['name'] }}</div>
            <div class="appt-type">{{ $appt['type'] }}</div>
          </div>
          <span class="badge badge-green">Confirmed</span>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- New clients + Programs -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- New client requests -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">New requests</span>
        <span class="badge badge-amber">4 pending</span>
      </div>
      <div class="card-body" style="padding-top:14px;">
        @foreach([
          ['name'=>'Fatou Diallo','prog'=>'Weight management','ago'=>'2h ago'],
          ['name'=>'Marco Rossi','prog'=>'Sports recovery','ago'=>'5h ago'],
          ['name'=>'Yuki Tanaka','prog'=>'Stress &amp; sleep','ago'=>'Yesterday'],
        ] as $req)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--bg2);">
          <div class="avatar-sm" style="background:var(--teal);">{{ strtoupper(substr($req['name'],0,2)) }}</div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:.88rem;font-weight:500;">{{ $req['name'] }}</div>
            <div style="font-size:.75rem;color:var(--text2);">{{ $req['prog'] }}</div>
          </div>
          <div style="font-size:.7rem;color:var(--text2);">{{ $req['ago'] }}</div>
        </div>
        @endforeach
        <div style="margin-top:14px;display:flex;gap:8px;">
          <a href="{{ route('admin.clients') }}" class="btn btn-primary btn-sm">Review all</a>
        </div>
      </div>
    </div>

    <!-- Program occupancy -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Program occupancy</span>
      </div>
      <div class="card-body" style="padding-top:14px;">
        @foreach([
          ['name'=>'Weight management','pct'=>82,'color'=>''],
          ['name'=>'Sports recovery','pct'=>60,'color'=>'teal'],
          ['name'=>'Mindfulness','pct'=>45,'color'=>'amber'],
          ['name'=>'Senior wellness','pct'=>90,'color'=>''],
        ] as $prog)
        <div style="margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:4px;">
            <span>{{ $prog['name'] }}</span>
            <span style="font-weight:500;color:var(--text2);">{{ $prog['pct'] }}%</span>
          </div>
          <div class="progress-bar">
            <div class="progress-fill {{ $prog['color'] }}" style="width:{{ $prog['pct'] }}%"></div>
          </div>
        </div>
        @endforeach
      </div>
    </div>

  </div>

</div>

<!-- Bottom section: recent clients table -->
<div class="card">
  <div class="card-header">
    <span class="card-title">Recent clients</span>
    <a href="{{ route('admin.clients') }}" class="btn btn-outline btn-sm">All clients →</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Client</th>
            <th>Program</th>
            <th>Practitioner</th>
            <th>Next visit</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($clients ?? [
            ['name'=>'Sophie Martin','prog'=>'Nutrition','prac'=>'Dr. Abe','date'=>'Today 09:00','status'=>'active'],
            ['name'=>'James Osei','prog'=>'Physiotherapy','prac'=>'Dr. Levi','date'=>'Today 10:30','status'=>'active'],
            ['name'=>'Amira Khalil','prog'=>'Yoga','prac'=>'Instructor Nora','date'=>'Today 11:15','status'=>'active'],
            ['name'=>'Leo Vance','prog'=>'Mental wellness','prac'=>'Dr. Chen','date'=>'Tomorrow','status'=>'pending'],
            ['name'=>'Clara Dupont','prog'=>'Cardio','prac'=>'Dr. Abe','date'=>'25 Mar','status'=>'inactive'],
          ] as $client)
          <tr>
            <td>
              <div class="avatar-row">
                <div class="avatar-sm">{{ strtoupper(substr($client['name'],0,2)) }}</div>
                <span style="font-weight:500;">{{ $client['name'] }}</span>
              </div>
            </td>
            <td><span class="badge badge-teal">{{ $client['prog'] }}</span></td>
            <td style="color:var(--text2);font-size:.85rem;">{{ $client['prac'] }}</td>
            <td style="font-size:.85rem;">{{ $client['date'] }}</td>
            <td>
              @if($client['status']==='active')
                <span class="badge badge-green">Active</span>
              @elseif($client['status']==='pending')
                <span class="badge badge-amber">Pending</span>
              @else
                <span class="badge badge-gray">Inactive</span>
              @endif
            </td>
            <td>
              <a href="#" class="btn btn-outline btn-sm">View</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection

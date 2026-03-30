@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">Centre <em>reports</em></h1>
    <p class="page-subtitle">Analytics and performance overview — {{ now()->format('F Y') }}</p>
  </div>
  <div style="display:flex;gap:10px;">
    <select style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:var(--sans);font-size:.86rem;background:var(--surface);">
      <option>This month</option>
      <option>Last month</option>
      <option>This quarter</option>
      <option>This year</option>
    </select>
    <button class="btn btn-outline">Export CSV</button>
  </div>
</div>

<!-- KPI row -->
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card">
    <span class="stat-icon">◎</span>
    <div class="stat-label">Total clients</div>
    <div class="stat-value">{{ $kpi['total_clients'] ?? 248 }}</div>
    <div class="stat-delta">↑ 12 new this month</div>
  </div>
  <div class="stat-card teal">
    <span class="stat-icon">◷</span>
    <div class="stat-label">Sessions delivered</div>
    <div class="stat-value">{{ $kpi['sessions'] ?? 186 }}</div>
    <div class="stat-delta">↑ 8% vs last month</div>
  </div>
  <div class="stat-card amber">
    <span class="stat-icon">◌</span>
    <div class="stat-label">Revenue</div>
    <div class="stat-value">€{{ number_format($kpi['revenue'] ?? 28400) }}</div>
    <div class="stat-delta">↑ 8.2% vs last month</div>
  </div>
  <div class="stat-card rose">
    <span class="stat-icon">◉</span>
    <div class="stat-label">Avg wellness score</div>
    <div class="stat-value">{{ $kpi['avg_wellness'] ?? 71 }}</div>
    <div class="stat-delta">↑ 3 pts this month</div>
  </div>
</div>

<div class="two-col" style="margin-bottom:24px;">

  <!-- Monthly revenue breakdown -->
  <div class="card">
    <div class="card-header"><span class="card-title">Revenue by month</span></div>
    <div class="card-body">
      @foreach([
        ['month'=>'Oct','amount'=>21400,'pct'=>75],
        ['month'=>'Nov','amount'=>23800,'pct'=>84],
        ['month'=>'Dec','amount'=>19200,'pct'=>68],
        ['month'=>'Jan','amount'=>24600,'pct'=>87],
        ['month'=>'Feb','amount'=>26100,'pct'=>92],
        ['month'=>'Mar','amount'=>28400,'pct'=>100],
      ] as $row)
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
        <div style="width:32px;font-size:.78rem;color:var(--text2);flex-shrink:0;">{{ $row['month'] }}</div>
        <div style="flex:1;">
          <div class="progress-bar">
            <div class="progress-fill" style="width:{{ $row['pct'] }}%"></div>
          </div>
        </div>
        <div style="width:72px;text-align:right;font-size:.85rem;font-weight:500;">€{{ number_format($row['amount']) }}</div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Program performance -->
  <div class="card">
    <div class="card-header"><span class="card-title">Program performance</span></div>
    <div class="card-body" style="padding:0;">
      <table>
        <thead>
          <tr><th>Program</th><th>Enrolled</th><th>Completed</th><th>Revenue</th></tr>
        </thead>
        <tbody>
          @foreach($programStats ?? [
            ['name'=>'Weight management','enrolled'=>48,'completed'=>12,'revenue'=>28800],
            ['name'=>'Sports recovery',  'enrolled'=>32,'completed'=>8, 'revenue'=>19200],
            ['name'=>'Mindfulness',      'enrolled'=>27,'completed'=>15,'revenue'=>13500],
            ['name'=>'Senior wellness',  'enrolled'=>22,'completed'=>6, 'revenue'=>11000],
            ['name'=>'Cardio fitness',   'enrolled'=>19,'completed'=>4, 'revenue'=>9500],
          ] as $p)
          <tr>
            <td style="font-size:.86rem;font-weight:500;">{{ $p['name'] }}</td>
            <td style="text-align:center;">{{ $p['enrolled'] }}</td>
            <td style="text-align:center;"><span class="badge badge-green">{{ $p['completed'] }}</span></td>
            <td>€{{ number_format($p['revenue']) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="two-col">

  <!-- Appointment stats -->
  <div class="card">
    <div class="card-header"><span class="card-title">Appointment breakdown</span></div>
    <div class="card-body">
      @foreach([
        ['label'=>'Completed', 'count'=>141,'color'=>'var(--accent)'],
        ['label'=>'Cancelled', 'count'=>18, 'color'=>'var(--rose)'],
        ['label'=>'No-show',   'count'=>7,  'color'=>'var(--amber)'],
        ['label'=>'Pending',   'count'=>20, 'color'=>'var(--teal)'],
      ] as $stat)
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px;">
        <div style="width:10px;height:10px;border-radius:50%;background:{{ $stat['color'] }};flex-shrink:0;"></div>
        <div style="flex:1;font-size:.88rem;">{{ $stat['label'] }}</div>
        <div style="font-family:var(--serif);font-size:1.2rem;">{{ $stat['count'] }}</div>
        <div style="width:50px;font-size:.78rem;color:var(--text2);">{{ round($stat['count']/186*100) }}%</div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Top practitioners -->
  <div class="card">
    <div class="card-header"><span class="card-title">Top practitioners</span></div>
    <div class="card-body" style="padding:0;">
      <table>
        <thead><tr><th>Practitioner</th><th>Sessions</th><th>Rating</th></tr></thead>
        <tbody>
          @foreach($practitioners ?? [
            ['name'=>'Dr. Abe','sessions'=>52,'rating'=>4.9],
            ['name'=>'Instructor Nora','sessions'=>44,'rating'=>4.8],
            ['name'=>'Dr. Levi','sessions'=>38,'rating'=>4.7],
            ['name'=>'Dr. Chen','sessions'=>31,'rating'=>4.9],
            ['name'=>'Coach Ray','sessions'=>21,'rating'=>4.6],
          ] as $p)
          <tr>
            <td>
              <div class="avatar-row">
                <div class="avatar-sm">{{ strtoupper(substr($p['name'],0,2)) }}</div>
                <span style="font-size:.86rem;font-weight:500;">{{ $p['name'] }}</span>
              </div>
            </td>
            <td style="text-align:center;">{{ $p['sessions'] }}</td>
            <td><span class="badge badge-amber">★ {{ $p['rating'] }}</span></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

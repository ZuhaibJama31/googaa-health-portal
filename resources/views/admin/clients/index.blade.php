@extends('layouts.app')
@section('title', 'Clients')

@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">Client <em>management</em></h1>
    <p class="page-subtitle">{{ $clients->total() ?? 0 }} clients registered at the centre</p>
  </div>
  <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">+ Add client</a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:16px 20px;">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
      <div style="flex:1;min-width:180px;">
        <label>Search</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email…">
      </div>
      <div style="min-width:160px;">
        <label>Status</label>
        <select name="status">
          <option value="">All</option>
          <option value="active"   {{ request('status')==='active'   ? 'selected':'' }}>Active</option>
          <option value="inactive" {{ request('status')==='inactive' ? 'selected':'' }}>Inactive</option>
        </select>
      </div>
      <div style="min-width:180px;">
        <label>Program</label>
        <select name="program_id">
          <option value="">All programs</option>
          @foreach($programs ?? [] as $prog)
            <option value="{{ $prog->id }}" {{ request('program_id')==$prog->id ? 'selected':'' }}>{{ $prog->name }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-sm" style="align-self:flex-end;margin-bottom:1px;">Filter</button>
      <a href="{{ route('admin.clients') }}" class="btn btn-outline btn-sm" style="align-self:flex-end;margin-bottom:1px;">Clear</a>
    </form>
  </div>
</div>

<!-- Clients table -->
<div class="card">
  <div class="card-body" style="padding:0;">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Client</th>
            <th>Contact</th>
            <th>Program</th>
            <th>Joined</th>
            <th>Next appt</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($clients ?? [] as $client)
          <tr>
            <td>
              <div class="avatar-row">
                <div class="avatar-sm" style="background:{{ ['var(--accent)','var(--teal)','var(--amber)'][($client->id ?? 0) % 3] }}">
                  {{ $client->initials ?? strtoupper(substr($client->name,0,2)) }}
                </div>
                <div>
                  <div style="font-weight:500;">{{ $client->name }}</div>
                  <div style="font-size:.75rem;color:var(--text2);">Age {{ $client->age ?? '—' }}</div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-size:.85rem;">{{ $client->email }}</div>
              <div style="font-size:.75rem;color:var(--text2);">{{ $client->phone ?? '—' }}</div>
            </td>
            <td>
              @if($client->programs->count())
                <span class="badge badge-teal">{{ $client->programs->first()->name }}</span>
              @else
                <span class="badge badge-gray">No program</span>
              @endif
            </td>
            <td style="font-size:.85rem;color:var(--text2);">{{ optional($client->created_at)->format('d M Y') }}</td>
            <td style="font-size:.85rem;">
              {{ optional($client->appointments->first())->scheduled_at?->format('d M, H:i') ?? '—' }}
            </td>
            <td>
              @if($client->is_active)
                <span class="badge badge-green">Active</span>
              @else
                <span class="badge badge-rose">Inactive</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:6px;">
                <a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-outline btn-sm">View</a>
                <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.clients.destroy', $client->id) }}" style="display:inline;">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm" style="background:#FAEAEA;color:#8A2A2A;border:none;"
                    data-confirm="Remove {{ $client->name }}? This cannot be undone.">Remove</button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:40px;color:var(--text2);">
              No clients found. <a href="{{ route('admin.clients.create') }}" class="auth-link">Add the first one →</a>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if(isset($clients) && $clients->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
      {{ $clients->withQueryString()->links() }}
    </div>
    @endif
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Staff')


@section('content')
<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
  <div>
    <h1 class="page-title">Manage <em>Staff</em></h1>
    <p class="page-subtitle">{{ count($staff ?? []) }} practitioners at the centre</p>
  </div>
  <button onclick="document.getElementById('add-staff-modal').style.display='flex'" class="btn btn-primary">+ Add Staff</button>
</div>

<div class="two-col">
  @forelse($staff ?? [] as $member)
  <div class="card">
    <div class="card-body" style="display:flex;gap:16px;align-items:flex-start;">
      <div style="width:56px;height:56px;border-radius:50%;background:var(--accent);color:#fff;font-family:var(--serif);font-size:1.3rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        {{ $member->initials }}
      </div>
      <div style="flex:1;min-width:0;">
        <div style="font-family:var(--serif);font-size:1.1rem;margin-bottom:2px;">{{ $member->name }}</div>
        <div style="font-size:.78rem;color:var(--text2);margin-bottom:8px;">{{ $member->staffProfile->specialisation ?? 'Wellness Practitioner' }}</div>
        <div style="font-size:.82rem;color:var(--text2);margin-bottom:10px;">{{ $member->email }}</div>
        @if($member->staffProfile?->bio)
          <p style="font-size:.82rem;color:var(--text2);line-height:1.5;margin-bottom:12px;">{{ Str::limit($member->staffProfile->bio, 120) }}</p>
        @endif
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span class="badge badge-teal">{{ $member->appointments->count() }} sessions</span>
          <a href="#" class="btn btn-outline btn-sm">View profile</a>
        </div>
      </div>
    </div>
  </div>
  @empty
  <div class="card" style="grid-column:1/-1;">
    <div class="card-body" style="text-align:center;padding:60px;color:var(--text2);">
      No staff members found.
    </div>
  </div>
  @endforelse
</div>

<!-- Add Staff modal -->
<div id="add-staff-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:200;align-items:center;justify-content:center;">
  <div style="background:var(--surface);border-radius:var(--radius-lg);padding:32px;width:100%;max-width:480px;box-shadow:var(--shadow-md);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
      <h2 style="font-family:var(--serif);font-size:1.3rem;">Add Staff</h2>
      <button onclick="document.getElementById('add-staff-modal').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--text2);">✕</button>
    </div>

    <form method="POST" action="{{ route('admin.staff.store') }}">
      @csrf

      <div class="form-group">
        <label>User *</label>
        <select name="user_id" required>
          <option value="">Select user…</option>
          @foreach($users ?? [] as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Specialisation *</label>
        <input type="text" name="specialisation" required placeholder="e.g., Nutritionist, Yoga Instructor">
      </div>

      <div class="form-group">
        <label>Qualifications *</label>
        <input type="text" name="qualifications" required placeholder="e.g., BSc Nutrition, Yoga Teacher Certificate">
      </div>

      <div class="form-group">
        <label>Bio *</label>
        <textarea name="bio" required placeholder="Write a short bio…"></textarea>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Add Staff</button>
        <button type="button" onclick="document.getElementById('add-staff-modal').style.display='none'" class="btn btn-outline">Cancel</button>
      </div>

    </form>
  </div>
</div>
@endsection

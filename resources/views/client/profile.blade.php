@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
  <h1 class="page-title">My <em>profile</em></h1>
  <p class="page-subtitle">Update your personal information and account settings</p>
</div>

<div class="two-col">

  <!-- Personal info -->
  <div class="card">
    <div class="card-header"><span class="card-title">Personal information</span></div>
    <div class="card-body">
      <form method="POST" action="{{ route('client.profile.update') }}">
        @csrf @method('PUT')
        <div style="text-align:center;margin-bottom:24px;">
          <div style="width:72px;height:72px;border-radius:50%;background:var(--accent);color:#fff;font-family:var(--serif);font-size:1.8rem;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
            {{ auth()->user()->initials }}
          </div>
          <div style="font-size:.78rem;color:var(--text2);">Member since {{ auth()->user()->created_at->format('F Y') }}</div>
        </div>
        <div class="form-group">
          <label>Full name</label>
          <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
          @error('name')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
          <label>Email address</label>
          <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
          @error('email')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>
        <div class="two-col">
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}">
          </div>
          <div class="form-group">
            <label>Date of birth</label>
            <input type="date" name="date_of_birth" value="{{ optional(auth()->user()->date_of_birth)->format('Y-m-d') }}">
          </div>
        </div>
        <div class="form-group">
          <label>Gender</label>
          <select name="gender">
            <option value="">Prefer not to say</option>
            @foreach(['male'=>'Male','female'=>'Female','non_binary'=>'Non-binary','prefer_not'=>'Prefer not to say'] as $val=>$lbl)
              <option value="{{ $val }}" {{ auth()->user()->gender===$val ? 'selected':'' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Address</label>
          <textarea name="address">{{ auth()->user()->address }}</textarea>
        </div>
        <div class="form-group">
          <label>Emergency contact</label>
          <input type="text" name="emergency_contact" value="{{ auth()->user()->emergency_contact }}" placeholder="Name — phone number">
        </div>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Change password -->
    <div class="card">
      <div class="card-header"><span class="card-title">Change password</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('client.profile.password') }}">
          @csrf @method('PUT')
          <div class="form-group">
            <label>Current password</label>
            <input type="password" name="current_password" required>
            @error('current_password')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label>New password</label>
            <input type="password" name="password" required>
            @error('password')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label>Confirm new password</label>
            <input type="password" name="password_confirmation" required>
          </div>
          <button type="submit" class="btn btn-outline">Update password</button>
        </form>
      </div>
    </div>

    <!-- Medical notes (read-only for client) -->
    <div class="card">
      <div class="card-header"><span class="card-title">Medical notes</span></div>
      <div class="card-body">
        @if(auth()->user()->medical_notes)
          <div style="background:var(--bg);padding:14px;border-radius:8px;border-left:3px solid var(--amber);font-size:.86rem;line-height:1.6;">
            {{ auth()->user()->medical_notes }}
          </div>
          <p style="font-size:.76rem;color:var(--text2);margin-top:10px;">To update your medical notes, please contact the centre directly.</p>
        @else
          <p style="color:var(--text2);font-size:.86rem;">No medical notes on file. Contact the centre to add information.</p>
        @endif
      </div>
    </div>

    <!-- Privacy -->
    <div class="card">
      <div class="card-header"><span class="card-title">Privacy & data</span></div>
      <div class="card-body">
        <p style="font-size:.85rem;color:var(--text2);margin-bottom:16px;line-height:1.6;">Your health data is encrypted and stored securely. We never share your personal information with third parties without your consent.</p>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <button class="btn btn-outline btn-sm" style="justify-content:flex-start;">Download my data</button>
          <button class="btn btn-outline btn-sm" style="justify-content:flex-start;color:var(--rose);border-color:var(--rose);" data-confirm="Request account deletion? This will notify the centre team.">Request account deletion</button>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection

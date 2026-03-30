@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="page-header">
  <h1 class="page-title">Centre <em>settings</em></h1>
  <p class="page-subtitle">Configure your health and wellness centre portal</p>
</div>

<div class="two-col">

  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Centre info -->
    <div class="card">
      <div class="card-header"><span class="card-title">Centre information</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf
          <input type="hidden" name="section" value="centre">
          <div class="form-group">
            <label>Centre name</label>
            <input type="text" name="centre_name" value="{{ $settings['centre_name'] ?? 'Googaa Health & Wellness' }}">
          </div>
          <div class="form-group">
            <label>Address</label>
            <textarea name="centre_address">{{ $settings['centre_address'] ?? '' }}</textarea>
          </div>
          <div class="two-col">
            <div class="form-group">
              <label>Phone</label>
              <input type="text" name="centre_phone" value="{{ $settings['centre_phone'] ?? '' }}">
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="centre_email" value="{{ $settings['centre_email'] ?? '' }}">
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </form>
      </div>
    </div>

    <!-- Booking settings -->
    <div class="card">
      <div class="card-header"><span class="card-title">Booking settings</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf
          <input type="hidden" name="section" value="booking">
          <div class="form-group">
            <label>Minimum notice (hours)</label>
            <input type="number" name="min_notice_hours" value="{{ $settings['min_notice_hours'] ?? 24 }}" min="1" max="168">
          </div>
          <div class="form-group">
            <label>Max advance booking (days)</label>
            <input type="number" name="max_advance_days" value="{{ $settings['max_advance_days'] ?? 60 }}" min="7" max="180">
          </div>
          <div class="form-group">
            <label>Default session duration (min)</label>
            <select name="default_duration">
              @foreach([30,45,60,90] as $d)
                <option {{ ($settings['default_duration']??60)==$d?'selected':'' }}>{{ $d }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-bottom:0;">
            <input type="checkbox" name="allow_self_booking" id="self_book" style="width:auto;" {{ ($settings['allow_self_booking']??true)?'checked':'' }}>
            <label for="self_book" style="text-transform:none;letter-spacing:0;font-size:.9rem;margin:0;">Allow clients to book appointments</label>
          </div>
          <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary btn-sm">Save</button>
          </div>
        </form>
      </div>
    </div>

  </div>

  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Notifications -->
    <div class="card">
      <div class="card-header"><span class="card-title">Notifications</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf
          <input type="hidden" name="section" value="notifications">
          @foreach([
            ['key'=>'notify_new_client',   'label'=>'New client registration'],
            ['key'=>'notify_booking',       'label'=>'New appointment booking'],
            ['key'=>'notify_cancellation',  'label'=>'Appointment cancellation'],
            ['key'=>'remind_client_24h',    'label'=>'Reminder to client 24h before'],
            ['key'=>'remind_client_1h',     'label'=>'Reminder to client 1h before'],
            ['key'=>'notify_overdue_invoice','label'=>'Overdue invoice alert'],
          ] as $n)
          <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <input type="checkbox" name="{{ $n['key'] }}" id="{{ $n['key'] }}" style="width:auto;"
              {{ ($settings[$n['key']]??true)?'checked':'' }}>
            <label for="{{ $n['key'] }}" style="text-transform:none;letter-spacing:0;font-size:.88rem;margin:0;">{{ $n['label'] }}</label>
          </div>
          @endforeach
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </form>
      </div>
    </div>

    <!-- Security -->
    <div class="card">
      <div class="card-header"><span class="card-title">Security</span></div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
          @csrf
          <input type="hidden" name="section" value="security">
          <div class="form-group">
            <label>Session timeout (minutes)</label>
            <select name="session_timeout">
              @foreach([15,30,60,120,240] as $t)
                <option {{ ($settings['session_timeout']??30)==$t?'selected':'' }}>{{ $t }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Max login attempts</label>
            <input type="number" name="max_login_attempts" value="{{ $settings['max_login_attempts']??6 }}" min="3" max="20">
          </div>
          <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-bottom:0;">
            <input type="checkbox" name="require_mfa" id="req_mfa" style="width:auto;" {{ ($settings['require_mfa']??false)?'checked':'' }}>
            <label for="req_mfa" style="text-transform:none;letter-spacing:0;font-size:.88rem;margin:0;">Require MFA for admin accounts</label>
          </div>
          <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary btn-sm">Save</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection

@extends('layouts.app')
@section('title', isset($client) ? 'Edit Client' : 'Add Client')

@section('content')
<div class="page-header">
  <h1 class="page-title">{{ isset($client) ? 'Edit <em>'.$client->name.'</em>' : 'Add a new client' }}</h1>
  <p class="page-subtitle">{{ isset($client) ? 'Update client information and settings' : 'Register a new client at the centre' }}</p>
</div>

<form method="POST" action="{{ isset($client) ? route('admin.clients.update', $client->id) : route('admin.clients.store') }}" enctype="multipart/form-data">
  @csrf
  @if(isset($client)) @method('PUT') @endif

  <div class="two-col" style="margin-bottom:20px;">

    <!-- Personal info -->
    <div class="card">
      <div class="card-header"><span class="card-title">Personal information</span></div>
      <div class="card-body">
        <div class="form-group">
          <label>Full name *</label>
          <input type="text" name="name" value="{{ old('name', $client->name ?? '') }}" required placeholder="Sophie Martin">
          @error('name')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
          <label>Email address *</label>
          <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" required placeholder="sophie@example.com">
          @error('email')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>
        <div class="two-col">
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}" placeholder="+33 6 00 00 00 00">
          </div>
          <div class="form-group">
            <label>Date of birth</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($client->date_of_birth ?? null)->format('Y-m-d')) }}">
          </div>
        </div>
        <div class="form-group">
          <label>Gender</label>
          <select name="gender">
            <option value="">Gender</option>
            @foreach(['male'=>'Male','female'=>'Female'] as $val=>$lbl)
              <option value="{{ $val }}" {{ old('gender', $client->gender ?? '')===$val ? 'selected':'' }}>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Address</label>
          <textarea name="address" placeholder="Street, city, postcode">{{ old('address', $client->address ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label>Emergency contact</label>
          <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $client->emergency_contact ?? '') }}" placeholder="Name — +33 6 00 00 00 00">
        </div>
      </div>
    </div>

    <!-- Health & program -->
    <div style="display:flex;flex-direction:column;gap:20px;">
      <div class="card">
        <div class="card-header"><span class="card-title">Health notes</span></div>
        <div class="card-body">
          <div class="form-group">
            <label>Medical notes / conditions</label>
            <textarea name="medical_notes" style="min-height:120px;" placeholder="Allergies, conditions, medications…">{{ old('medical_notes', $client->medical_notes ?? '') }}</textarea>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><span class="card-title">Program enrolment</span></div>
        <div class="card-body">
          <div class="form-group">
            <label>Assign to program</label>
            <select name="program_id">
              <option value="">No program yet</option>
              @foreach($programs ?? [] as $prog)
                <option value="{{ $prog->id }}" {{ old('program_id')==$prog->id ? 'selected':'' }}>{{ $prog->name }} ({{ $prog->duration_weeks }}w)</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Start date</label>
            <input type="date" name="start_date" value="{{ old('start_date') }}">
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><span class="card-title">Account settings</span></div>
        <div class="card-body">
          @if(!isset($client))
          <div class="form-group">
            <label>Temporary password *</label>
            <input type="password" name="password" required placeholder="Min 8 characters">
            @error('password')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
          </div>
          @endif
          <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-bottom:0;">
            <input type="checkbox" name="is_active" id="is_active" value="1"
              {{ old('is_active', ($client->is_active ?? true) ? '1':'0')==='1' ? 'checked':'' }}
              style="width:auto;">
            <label for="is_active" style="text-transform:none;letter-spacing:0;font-size:.9rem;margin:0;">Account is active</label>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:12px;">
    <button type="submit" class="btn btn-primary">{{ isset($client) ? 'Save changes' : 'Create client' }}</button>
    <a href="{{ route('admin.clients') }}" class="btn btn-outline">Cancel</a>
  </div>
</form>
@endsection

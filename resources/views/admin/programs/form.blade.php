@extends('layouts.app')
@section('title', isset($program) ? 'Edit Program' : 'New Program')

@section('content')
<div class="page-header">
  <h1 class="page-title">{{ isset($program) ? 'Edit <em>'.$program->name.'</em>' : 'New <em>program</em>' }}</h1>
  <p class="page-subtitle">{{ isset($program) ? 'Update program details' : 'Create a new wellness program for the centre' }}</p>
</div>

<div class="two-col">
  <div class="card">
    <div class="card-header"><span class="card-title">Program details</span></div>
    <div class="card-body">
      <form method="POST" action="{{ isset($program) ? route('admin.programs.update',$program->id) : route('admin.programs.store') }}">
        @csrf
        @if(isset($program)) @method('PUT') @endif

        <div class="form-group">
          <label>Program name *</label>
          <input type="text" name="name" value="{{ old('name',$program->name??'') }}" required placeholder="e.g. Weight Management 12-Week">
          @error('name')<span style="font-size:.78rem;color:var(--rose);">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" style="min-height:120px;" placeholder="Describe the program goals, structure, and who it's for…">{{ old('description',$program->description??'') }}</textarea>
        </div>

        <div class="two-col">
          <div class="form-group">
            <label>Category *</label>
            <select name="category" required>
              @foreach(['nutrition'=>'Nutrition','physiotherapy'=>'Physiotherapy','mental'=>'Mental wellness','cardio'=>'Cardio','yoga'=>'Yoga','general'=>'General wellness'] as $val=>$lbl)
                <option value="{{ $val }}" {{ old('category',$program->category??'')===$val?'selected':'' }}>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Duration (weeks) *</label>
            <input type="number" name="duration_weeks" value="{{ old('duration_weeks',$program->duration_weeks??12) }}" required min="1" max="52">
          </div>
        </div>

        <div class="two-col">
          <div class="form-group">
            <label>Max clients *</label>
            <input type="number" name="max_clients" value="{{ old('max_clients',$program->max_clients??20) }}" required min="1">
          </div>
          <div class="form-group">
            <label>Price (€) *</label>
            <input type="number" name="price" value="{{ old('price',$program->price??0) }}" required min="0" step="0.01">
          </div>
        </div>

        <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
          <input type="checkbox" name="is_active" id="is_active" value="1" style="width:auto;"
            {{ old('is_active',($program->is_active??true)?'1':'0')==='1'?'checked':'' }}>
          <label for="is_active" style="text-transform:none;letter-spacing:0;font-size:.9rem;margin:0;">Program is active (visible for enrolment)</label>
        </div>

        <div style="display:flex;gap:10px;">
          <button type="submit" class="btn btn-primary">{{ isset($program)?'Save changes':'Create program' }}</button>
          <a href="{{ route('admin.programs') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  @if(isset($program))
  <div class="card">
    <div class="card-header">
      <span class="card-title">Enrolled clients</span>
      <span class="badge badge-teal">{{ $program->clients->count() }} / {{ $program->max_clients }}</span>
    </div>
    <div class="card-body" style="padding:0;">
      <table>
        <thead><tr><th>Client</th><th>Start</th><th>Progress</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($program->clients as $client)
          <tr>
            <td>
              <div class="avatar-row">
                <div class="avatar-sm">{{ $client->initials }}</div>
                <a href="{{ route('admin.clients.show',$client->id) }}" style="font-size:.86rem;font-weight:500;color:var(--text);text-decoration:none;">{{ $client->name }}</a>
              </div>
            </td>
            <td style="font-size:.82rem;">{{ optional($client->pivot->start_date)->format('d M Y') ?? '—' }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:8px;">
                <div class="progress-bar" style="flex:1;">
                  <div class="progress-fill" style="width:{{ $client->pivot->progress_pct }}%"></div>
                </div>
                <span style="font-size:.78rem;color:var(--text2);min-width:28px;">{{ $client->pivot->progress_pct }}%</span>
              </div>
            </td>
            <td><span class="badge badge-{{ $client->pivot->status==='active'?'green':($client->pivot->status==='completed'?'teal':'gray') }}">{{ ucfirst($client->pivot->status) }}</span></td>
          </tr>
          @empty
          <tr><td colspan="4" style="padding:20px;color:var(--text2);font-size:.85rem;">No clients enrolled yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @endif
</div>
@endsection

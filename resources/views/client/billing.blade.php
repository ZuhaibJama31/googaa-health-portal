@extends('layouts.app')
@section('title', 'Billing')

@section('content')
<div class="page-header">
  <h1 class="page-title">My <em>billing</em></h1>
  <p class="page-subtitle">Invoices and payment history</p>
</div>

<!-- Summary -->
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card">
    <span class="stat-icon">◌</span>
    <div class="stat-label">Outstanding</div>
    <div class="stat-value">€{{ number_format($outstanding ?? 0, 2) }}</div>
    <div class="stat-delta {{ ($outstanding ?? 0) > 0 ? 'down' : '' }}">
      {{ ($outstanding ?? 0) > 0 ? 'Payment due' : 'All paid ✓' }}
    </div>
  </div>
  <div class="stat-card teal">
    <span class="stat-icon">◉</span>
    <div class="stat-label">Paid this year</div>
    <div class="stat-value">€{{ number_format($paidThisYear ?? 0, 2) }}</div>
    <div class="stat-delta">{{ $invoiceCount ?? 0 }} invoices</div>
  </div>
  <div class="stat-card amber">
    <span class="stat-icon">◎</span>
    <div class="stat-label">Current program</div>
    <div class="stat-value" style="font-size:1.4rem;">{{ $activeProgram->name ?? 'None' }}</div>
    <div class="stat-delta">€{{ number_format($activeProgram->price ?? 0, 2) }}</div>
  </div>
</div>

<!-- Outstanding invoices -->
@if(($outstanding ?? 0) > 0)
<div class="alert" style="background:#FDF1E0;color:#8A5A0A;border-left:3px solid var(--amber);margin-bottom:20px;">
  You have outstanding invoices totalling €{{ number_format($outstanding, 2) }}. Please contact the centre to arrange payment.
</div>
@endif

<!-- Invoice table -->
<div class="card">
  <div class="card-header">
    <span class="card-title">All invoices</span>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Invoice #</th>
            <th>Description</th>
            <th>Issued</th>
            <th>Due</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($invoices ?? [] as $inv)
          <tr>
            <td style="font-weight:500;font-family:var(--mono,monospace);font-size:.82rem;">{{ $inv->invoice_number }}</td>
            <td style="font-size:.85rem;">
              @if($inv->line_items)
                {{ collect(json_decode($inv->line_items, true))->pluck('description')->implode(', ') }}
              @else
                Wellness services
              @endif
            </td>
            <td style="font-size:.82rem;">{{ $inv->issued_at->format('d M Y') }}</td>
            <td style="font-size:.82rem;{{ $inv->status==='overdue' ? 'color:var(--rose);font-weight:500;' : '' }}">
              {{ $inv->due_at->format('d M Y') }}
            </td>
            <td style="font-weight:500;">€{{ number_format($inv->amount, 2) }}</td>
            <td>
              @php $bc=['paid'=>'green','overdue'=>'rose','sent'=>'amber','draft'=>'gray','cancelled'=>'gray'][$inv->status]??'gray'; @endphp
              <span class="badge badge-{{ $bc }}">{{ ucfirst($inv->status) }}</span>
              @if($inv->paid_at)
                <div style="font-size:.7rem;color:var(--text2);margin-top:2px;">Paid {{ $inv->paid_at->format('d M Y') }}</div>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;padding:40px;color:var(--text2);">
              No invoices yet.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

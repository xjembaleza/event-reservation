@extends('layouts.ui')
@section('content')

<p class="section-label">Administration</p>
<h1 class="page-title">Admin Dashboard</h1>
<div class="page-divider"></div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card card-elegant">
        <span class="stat-num">{{ $stats['total'] }}</span>
        <span class="stat-label">Total Reservations</span>
    </div>
    <div class="stat-card card-elegant">
        <span class="stat-num" style="color:#f4c430;">{{ $stats['pending'] }}</span>
        <span class="stat-label">Pending</span>
    </div>
    <div class="stat-card card-elegant">
        <span class="stat-num" style="color:#198754;">{{ $stats['confirmed'] }}</span>
        <span class="stat-label">Confirmed</span>
    </div>
    <div class="stat-card card-elegant">
        <span class="stat-num" style="color:#dc3545;">{{ $stats['cancelled'] }}</span>
        <span class="stat-label">Cancelled</span>
    </div>
</div>

{{-- By Venue --}}
<div class="form-section" style="margin-top:1.5rem;">
    <p class="form-section-label">Reservations by Venue</p>
    @foreach($byVenue as $row)
    <div style="display:flex; justify-content:space-between; padding:0.4rem 0; border-bottom:1px solid var(--border);">
        <span>{{ $row->venue }}</span><strong>{{ $row->total }}</strong>
    </div>
    @endforeach
</div>

{{-- By Service --}}
<div class="form-section">
    <p class="form-section-label">Reservations by Event Type</p>
    @foreach($byService as $row)
    <div style="display:flex; justify-content:space-between; padding:0.4rem 0; border-bottom:1px solid var(--border);">
        <span>{{ $row->event_type }}</span><strong>{{ $row->total }}</strong>
    </div>
    @endforeach
</div>

{{-- Recent Reservations --}}
<div class="form-section">
    <p class="form-section-label">Recent Reservations</p>
    <div style="overflow-x:auto;">
    <table class="elegant-table">
        <thead><tr>
            <th>Client</th><th>Venue</th><th>Date</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @foreach($recent as $r)
        <tr>
            <td>{{ $r->client_name }}</td>
            <td>{{ $r->venue }}</td>
            <td>{{ $r->event_date }}</td>
            <td>
                <span class="status-badge
                    @if($r->status=='Confirmed') status-confirmed
                    @elseif($r->status=='Cancelled') status-cancelled
                    @else status-pending @endif">
                    {{ $r->status }}
                </span>
            </td>
            <td><a href="/reservation/update/{{ $r->id }}" class="btn-outline-teal" style="padding:4px 10px;font-size:0.7rem;">Edit</a></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>

{{-- Recent Reviews --}}
<div class="form-section">
    <p class="form-section-label">Recent Reviews</p>
    @forelse($reviews as $rv)
    <div style="padding:0.75rem 0; border-bottom:1px solid var(--border);">
        <strong>{{ $rv->reservation->client_name }}</strong> — 
        {{ str_repeat('★', $rv->rating) }}{{ str_repeat('☆', 5 - $rv->rating) }}
        <p style="font-size:0.82rem; color:var(--text-light); margin:0.25rem 0 0;">{{ $rv->comment }}</p>
    </div>
    @empty
        <p style="color:var(--text-light); font-size:0.85rem;">No reviews yet.</p>
    @endforelse
</div>

<div style="display:flex; gap:12px; margin-top:1rem;">
    <a href="/admin/blocked-dates" class="btn-outline-teal">Manage Blocked Dates</a>
    <a href="/admin/reports" class="btn-primary-elegant">View Reports</a>
</div>

<style>
    .stats-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:1rem; }
    .stat-card { padding:1.5rem; text-align:center; }
    .stat-num { display:block; font-family:'Cormorant Garamond',serif; font-size:2.5rem; font-weight:700; color:var(--teal-dark); }
    .stat-label { font-size:0.72rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--text-light); }
</style>
@endsection
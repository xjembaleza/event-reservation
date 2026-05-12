@extends('layouts.ui')
@section('content')

<div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:0.25rem;">
    <div>
        <p class="section-label">Manage Bookings</p>
        <h1 class="page-title">Reservations</h1>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
        @if(auth()->user()->is_admin)
            <a href="/admin/dashboard" class="btn-outline-teal">Admin Dashboard</a>
        @endif
        <a href="/reservation/new" class="btn-primary-elegant">New Reservation</a>
    </div>
</div>
<div class="page-divider"></div>

@if(session('success'))
    <div class="alert-elegant" style="color:green; border-color:green; margin-bottom:1rem;">{{ session('success') }}</div>
@endif

{{-- Search & Filter --}}
<form method="GET" action="/reservation/list" style="margin-bottom:1.25rem;">
    <div class="form-section" style="padding:1rem 1.25rem; margin-bottom:0;">
        <div style="display:grid; grid-template-columns: 1fr 160px 160px 160px auto; gap:0.75rem; align-items:end;">
            <div class="form-group-elegant" style="margin:0;">
                <label class="form-label-elegant">Search</label>
                <input type="text" name="search" class="form-control-elegant"
                    placeholder="Name, email, venue, event..." value="{{ request('search') }}">
            </div>
            <div class="form-group-elegant" style="margin:0;">
                <label class="form-label-elegant">Status</label>
                <select name="status" class="form-select-elegant">
                    <option value="">All</option>
                    <option value="Pending"   {{ request('status')=='Pending'   ? 'selected' : '' }}>Pending</option>
                    <option value="Confirmed" {{ request('status')=='Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Cancelled" {{ request('status')=='Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="form-group-elegant" style="margin:0;">
                <label class="form-label-elegant">Venue</label>
                <select name="venue" class="form-select-elegant">
                    <option value="">All</option>
                    <option value="Garden"   {{ request('venue')=='Garden'   ? 'selected' : '' }}>Garden Oasis</option>
                    <option value="Ballroom" {{ request('venue')=='Ballroom' ? 'selected' : '' }}>Grand Ballroom</option>
                    <option value="Coastal"  {{ request('venue')=='Coastal'  ? 'selected' : '' }}>Coastal Retreat</option>
                </select>
            </div>
            <div class="form-group-elegant" style="margin:0;">
                <label class="form-label-elegant">Date</label>
                <input type="date" name="date" class="form-control-elegant" value="{{ request('date') }}">
            </div>
            <div style="display:flex; gap:6px;">
                <button type="submit" class="btn-primary-elegant" style="padding:9px 16px;">Filter</button>
                <a href="/reservation/list" class="btn-secondary-elegant" style="padding:9px 14px;">Clear</a>
            </div>
        </div>
    </div>
</form>

@if($reservations->isEmpty())
    <div class="alert-elegant">No reservations found. <a href="/reservation/new">Create one!</a></div>
@else
<div class="elegant-table-wrap" style="overflow-x:auto;">
    <table class="elegant-table">
        <thead>
            <tr>
                <th>Client</th><th>Email</th><th>Phone</th><th>Service</th>
                <th>Venue</th><th>Date</th><th>Time</th><th>Guests</th>
                <th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservations as $reservation)
            <tr>
                <td style="font-weight:500;">{{ $reservation->client_name }}</td>
                <td>{{ $reservation->email }}</td>
                <td>{{ $reservation->phone }}</td>
                <td>{{ $reservation->event_type }}</td>
                <td>{{ $reservation->venue }}</td>
                <td>{{ $reservation->event_date }}</td>
                <td>{{ $reservation->event_time }}</td>
                <td>{{ $reservation->guest_count }}</td>
                <td>
                    <span class="status-badge
                        @if($reservation->status=='Confirmed') status-confirmed
                        @elseif($reservation->status=='Cancelled') status-cancelled
                        @else status-pending @endif">
                        {{ $reservation->status }}
                    </span>
                </td>
                <td>
                    <div style="display:flex; gap:5px; flex-wrap:wrap;">
                        <a href="/reservation/update/{{ $reservation->id }}" class="btn-outline-teal" style="padding:4px 10px;font-size:0.7rem;">Edit</a>

                        @if($reservation->status !== 'Cancelled')
                        <a href="/reservation/{{ $reservation->id }}/cancel"
                           onclick="return confirm('Cancel this reservation?')"
                           class="btn-outline-teal" style="padding:4px 10px;font-size:0.7rem; border-color:#f4c430; color:#a07800;">Cancel</a>
                        @endif

                        @if($reservation->status === 'Confirmed' && now()->gt($reservation->event_date) && !$reservation->review)
                        <a href="/reservation/{{ $reservation->id }}/review"
                           class="btn-outline-teal" style="padding:4px 10px;font-size:0.7rem; border-color:#198754; color:#198754;">Review</a>
                        @endif

                        @if(auth()->user()->is_admin)
                        <a href="javascript:void(0)" onclick="deleteReservation({{ $reservation->id }})"
                           class="btn-danger-elegant" style="padding:4px 10px;font-size:0.7rem;">Delete</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div style="margin-top:1rem;">
    {{ $reservations->withQueryString()->links() }}
</div>
@endif

@endsection
@section('script')
<script>
    function deleteReservation(id) {
        if (confirm('Delete this reservation permanently?')) {
            location.href = '/reservation/delete/' + id;
        }
    }
</script>
@endsection
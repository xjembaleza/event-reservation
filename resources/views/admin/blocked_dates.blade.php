@extends('layouts.ui')
@section('content')

<p class="section-label">Administration</p>
<h1 class="page-title">Blocked Dates</h1>
<div class="page-divider"></div>

@if(session('success'))
    <div class="alert-elegant" style="color:green;">{{ session('success') }}</div>
@endif

<div class="reservation-layout">
<div class="form-col">
    <div class="form-section">
        <p class="form-section-label">Block a Date</p>
        <form action="/admin/blocked-dates" method="POST">
            @csrf
            <div class="form-row-2">
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Date to Block</label>
                    <input type="date" name="date" class="form-control-elegant" required>
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Reason (optional)</label>
                    <input type="text" name="reason" class="form-control-elegant" placeholder="e.g. Maintenance">
                </div>
            </div>
            @error('date')<p style="color:red;font-size:0.8rem;">{{ $message }}</p>@enderror
            <button type="submit" class="btn-primary-elegant" style="margin-top:0.5rem;">Block Date</button>
        </form>
    </div>

    <div class="form-section">
        <p class="form-section-label">Currently Blocked</p>
        @forelse($blocked as $b)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0; border-bottom:1px solid var(--border);">
            <div>
                <strong>{{ \Carbon\Carbon::parse($b->date)->format('F j, Y') }}</strong>
                @if($b->reason)<span style="color:var(--text-light); font-size:0.8rem;"> — {{ $b->reason }}</span>@endif
            </div>
            <a href="/admin/blocked-dates/delete/{{ $b->id }}"
               onclick="return confirm('Unblock this date?')"
               class="btn-danger-elegant" style="padding:4px 10px; font-size:0.7rem;">Unblock</a>
        </div>
        @empty
            <p style="color:var(--text-light); font-size:0.85rem;">No dates blocked.</p>
        @endforelse
    </div>
</div>
</div>
@endsection
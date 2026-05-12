@extends('layouts.ui')
@section('content')

<p class="section-label">Post-Event</p>
<h1 class="page-title">Leave a Review</h1>
<p class="page-subtitle">{{ $reservation->client_name }} · {{ $reservation->event_type }} at {{ $reservation->venue }}</p>
<div class="page-divider"></div>

<div style="max-width:540px;">
    <form action="/reservation/{{ $reservation->id }}/review" method="POST">
        @csrf
        <div class="form-section">
            <p class="form-section-label">Your Rating</p>
            <div class="star-rating" id="starRating">
                @for($i = 1; $i <= 5; $i++)
                <span class="star" data-value="{{ $i }}" onclick="setRating({{ $i }})">&#9733;</span>
                @endfor
            </div>
            <input type="hidden" name="rating" id="ratingInput">

            <div class="form-group-elegant" style="margin-top:1.25rem;">
                <label class="form-label-elegant">Comments (optional)</label>
                <textarea name="comment" class="form-control-elegant" rows="4"
                    placeholder="Tell us about your experience..."></textarea>
            </div>
        </div>
        @if($errors->any())
            <div class="alert-elegant" style="color:red;">{{ $errors->first() }}</div>
        @endif
        <button type="submit" class="btn-primary-elegant">Submit Review</button>
        <a href="/reservation/list" class="btn-secondary-elegant" style="margin-left:8px;">Skip</a>
    </form>
</div>

<style>
    .star-rating { display:flex; gap:8px; }
    .star { font-size:2rem; color:var(--border); cursor:pointer; transition:color 0.15s; }
    .star.active { color:#f4c430; }
</style>
@endsection
@section('script')
<script>
    function setRating(val) {
        document.getElementById('ratingInput').value = val;
        document.querySelectorAll('.star').forEach((s, i) => {
            s.classList.toggle('active', i < val);
        });
    }
</script>
@endsection
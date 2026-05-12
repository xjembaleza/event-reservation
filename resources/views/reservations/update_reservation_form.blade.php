@extends('layouts.ui')
@section('content')

<p class="section-label">Edit Booking</p>
<h1 class="page-title">Update Reservation</h1>
<p class="page-subtitle">{{ $reservation->client_name }}</p>
<div class="page-divider"></div>

<div class="reservation-layout">
    <div class="form-col">
        <form action="" method="post">
            @csrf

            <div class="form-section">
                <p class="form-section-label">Client Information</p>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Full Name</label>
                        <input type="text" name="client_name" class="form-control-elegant" value="{{ $reservation->client_name }}">
                    </div>
                    <div></div>
                </div>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Email Address</label>
                        <input type="email" name="email" class="form-control-elegant" value="{{ $reservation->email }}">
                    </div>
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Phone Number</label>
                        <input type="text" name="phone" class="form-control-elegant" value="{{ $reservation->phone }}">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <p class="form-section-label">Select a Venue</p>
                <input type="hidden" name="venue" id="venueInput" value="{{ $reservation->venue }}">
                <div class="select-cards-grid">
                    @php
                    $venues = [
                        ['val'=>'Garden',   'label'=>'Garden Oasis',   'sub'=>'Up to 250 guests · Outdoor', 'img'=>'image.jpeg'],
                        ['val'=>'Ballroom', 'label'=>'Grand Ballroom', 'sub'=>'Up to 500 guests · Indoor',  'img'=>'image.jpeg'],
                        ['val'=>'Coastal',  'label'=>'Coastal Retreat','sub'=>'Up to 300 guests · Seaside', 'img'=>'image.jpeg'],
                    ];
                    @endphp
                    @foreach($venues as $v)
                    <div class="select-card venue-select-card card-elegant {{ $reservation->venue == $v['val'] ? 'selected' : '' }}"
                         data-value="{{ $v['val'] }}" onclick="selectCard(this,'venueInput')">
                        <div class="select-card-img">
                            <img src="{{ $v['img'] }}" alt="{{ $v['label'] }}" onerror="this.style.display='none'">
                        </div>
                        <div class="select-card-body">
                            <span class="select-card-name">{{ $v['label'] }}</span>
                            <span class="select-card-sub">{{ $v['sub'] }}</span>
                        </div>
                        <span class="select-card-check">
                            <img src="icon.png" alt="✓" onerror="this.outerHTML='✓'">
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="form-section">
                <p class="form-section-label">Event / Service Type</p>
                <input type="hidden" name="event_type" id="serviceInput" value="{{ $reservation->event_type }}">
                <div class="service-cards-grid">
                    @php
                    $services = [
                        ['val'=>'Debut','label'=>'Debut','img'=>'icon.png'],
                        ['val'=>'Prom','label'=>'Prom','img'=>'icon.png'],
                        ['val'=>'Reunion','label'=>'Reunion','img'=>'icon.png'],
                        ['val'=>'Meeting','label'=>'Meeting','img'=>'icon.png'],
                        ['val'=>'Wedding','label'=>'Wedding','img'=>'icon.png'],
                        ['val'=>'Birthday','label'=>'Birthday','img'=>'icon.png'],
                        ['val'=>'Outing','label'=>'Outing','img'=>'icon.png'],
                        ['val'=>'Hangout','label'=>'Hangout','img'=>'icon.png'],
                        ['val'=>'Other','label'=>'Other','img'=>'icon.png'],
                    ];
                    @endphp
                    @foreach($services as $s)
                    <div class="service-pill card-elegant {{ $reservation->event_type == $s['val'] ? 'selected' : '' }}"
                         data-value="{{ $s['val'] }}" onclick="selectService(this)">
                        <img src="{{ $s['img'] }}" class="service-pill-icon" alt="{{ $s['label'] }}" onerror="this.outerHTML='<span class=\'svc-icon-fb\'></span>'">
                        <span class="service-pill-label">{{ $s['label'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div id="otherInput" style="{{ $reservation->event_type=='Other' ? '' : 'display:none;' }} margin-top:0.75rem;">
                    <textarea name="other_specification" class="form-control-elegant" placeholder="Please describe your event..." rows="3">{{ $reservation->other_specification ?? '' }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <p class="form-section-label">Event Schedule & Details</p>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Event Date</label>
                        <input type="date" name="event_date" class="form-control-elegant" value="{{ $reservation->event_date }}">
                    </div>
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Event Time</label>
                        <input type="time" name="event_time" class="form-control-elegant" value="{{ $reservation->event_time }}">
                    </div>
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Number of Guests</label>
                    <input type="number" name="guest_count" class="form-control-elegant" value="{{ $reservation->guest_count }}" min="1">
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Special Requests <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:0.72rem;color:var(--text-light);">(optional)</span></label>
                    <textarea name="special_requests" class="form-control-elegant">{{ $reservation->special_requests }}</textarea>
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Reservation Status</label>
                    <select name="status" class="form-select-elegant">
                        <option value="Pending"   @if($reservation->status=='Pending')   selected @endif>Pending</option>
                        <option value="Confirmed" @if($reservation->status=='Confirmed') selected @endif>Confirmed</option>
                        <option value="Cancelled" @if($reservation->status=='Cancelled') selected @endif>Cancelled</option>
                    </select>
                </div>
                <div class="form-group-elegant" style="margin-top:0.75rem;">
                    <label class="form-label-elegant">Availability Calendar</label>
                    <div id="availCalendar" style="font-size:0.82rem; color:var(--text-light);">Loading...</div>
                </div>


            </div>

            <div style="display:flex; gap:12px; margin-top:0.5rem;">
                <button type="submit" class="btn-primary-elegant">
                    <img src="icon.png" class="btn-icon" alt="" onerror="this.style.display='none'">Update Reservation
                </button>
                <a href="/reservation/list" class="btn-secondary-elegant">Cancel</a>
            </div>
        </form>
    </div>

    <div class="summary-col">
        <div class="summary-card">
            <p class="section-label" style="margin-bottom:0.25rem;">Current Booking</p>
            <h4 style="font-family:'Cormorant Garamond',serif; color:var(--teal-dark); font-size:1.2rem; margin-bottom:1.25rem;">{{ $reservation->client_name }}</h4>
            <div class="summary-item"><span class="summary-key">Venue</span><span class="summary-val" id="sumVenue">{{ $reservation->venue ?: '—' }}</span></div>
            <div class="summary-item"><span class="summary-key">Service</span><span class="summary-val" id="sumService">{{ $reservation->event_type ?: '—' }}</span></div>
            <div class="summary-item"><span class="summary-key">Date</span><span class="summary-val">{{ $reservation->event_date ?: '—' }}</span></div>
            <div class="summary-item"><span class="summary-key">Guests</span><span class="summary-val">{{ $reservation->guest_count ?: '—' }}</span></div>
            <div class="summary-item"><span class="summary-key">Status</span>
                <span class="status-badge
                    @if($reservation->status=='Confirmed') status-confirmed
                    @elseif($reservation->status=='Cancelled') status-cancelled
                    @else status-pending @endif">
                    {{ $reservation->status }}
                </span>
            </div>
        </div>
    </div>
</div>

<style>
    .reservation-layout { display: grid; grid-template-columns: 1fr 280px; gap: 2rem; align-items: start; }
    .form-section { background: var(--warm-white); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .form-section-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--teal); margin-bottom: 1rem; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .select-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; }
    .select-card { cursor: pointer; }
    .select-card.selected { border-color: var(--teal) !important; box-shadow: 0 0 0 3px rgba(45,125,125,0.15) !important; }
    .venue-select-card { overflow: hidden; position: relative; }
    .select-card-img { height: 90px; overflow: hidden; background: var(--cream-dark); }
    .select-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
    .select-card:hover .select-card-img img { transform: scale(1.05); }
    .select-card-body { padding: 0.6rem 0.75rem; }
    .select-card-name { display: block; font-family: 'Cormorant Garamond', serif; font-size: 0.95rem; font-weight: 600; color: var(--teal-dark); }
    .select-card-sub { display: block; font-size: 0.7rem; color: var(--text-light); margin-top: 1px; }
    .select-card-check { position: absolute; top: 8px; right: 8px; width: 22px; height: 22px; background: var(--teal); border-radius: 50%; display: none; align-items: center; justify-content: center; }
    .select-card-check img { width: 11px; height: 11px; filter: brightness(0) invert(1); }
    .select-card.selected .select-card-check { display: flex; }
    .service-cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.65rem; }
    .service-pill { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 0.9rem 0.5rem; text-align: center; cursor: pointer; }
    .service-pill.selected { border-color: var(--teal) !important; background: rgba(45,125,125,0.05); }
    .service-pill-icon { width: 28px; height: 28px; object-fit: contain; }
    .svc-icon-fb { width: 28px; height: 28px; background: linear-gradient(135deg, var(--teal-light), var(--rose)); border-radius: 50%; display: block; }
    .service-pill-label { font-size: 0.78rem; font-weight: 600; color: var(--text-mid); letter-spacing: 0.04em; }
    .service-pill.selected .service-pill-label { color: var(--teal-dark); }
    .summary-card { background: var(--warm-white); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; position: sticky; top: 90px; }
    .summary-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--cream-dark); flex-wrap: wrap; gap: 4px; }
    .summary-key { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-light); }
    .summary-val { font-size: 0.85rem; color: var(--teal-dark); font-weight: 500; text-align: right; }
    .btn-icon { width: 14px; height: 14px; object-fit: contain; opacity: 0.85; }
    @media (max-width: 900px) {
        .reservation-layout { grid-template-columns: 1fr; }
        .summary-col { order: -1; }
        .summary-card { position: static; }
        .select-cards-grid { grid-template-columns: repeat(3,1fr); }
    }
    @media (max-width: 600px) {
        .form-row-2 { grid-template-columns: 1fr; }
        .select-cards-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection
@section('script')
<script>
    function selectCard(el, inputId) {
        el.parentElement.querySelectorAll('.select-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById(inputId).value = el.dataset.value;
        if (inputId === 'venueInput') document.getElementById('sumVenue').textContent = el.querySelector('.select-card-name')?.textContent || el.dataset.value;
    }
    function selectService(el) {
        el.parentElement.querySelectorAll('.service-pill').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('serviceInput').value = el.dataset.value;
        document.getElementById('sumService').textContent = el.querySelector('.service-pill-label').textContent;
        document.getElementById('otherInput').style.display = el.dataset.value === 'Other' ? 'block' : 'none';
    }

    // Availability calendar
    async function loadCalendar(venue) {
        const res = await fetch('/api/availability?venue=' + (venue || ''));
        const data = await res.json();
        const blocked = [...data.booked, ...data.blocked];
        const cal = document.getElementById('availCalendar');
        if (!blocked.length) { cal.textContent = 'All dates are currently available.'; return; }
        cal.innerHTML = '<strong>Unavailable dates:</strong> ' +
            blocked.map(d => `<span style="display:inline-block;background:var(--cream-dark);border-radius:4px;padding:2px 7px;margin:2px;">${d}</span>`).join('');
    }

    // Load on page ready and when venue changes
    document.addEventListener('DOMContentLoaded', () => {
        loadCalendar(document.getElementById('venueInput').value);
    });

    // Hook into existing selectCard to reload calendar per venue
    const _origSelectCard = selectCard;
    window.selectCard = function(el, inputId) {
        _origSelectCard(el, inputId);
        if (inputId === 'venueInput') loadCalendar(el.dataset.value);
};
    
</script>
@endsection

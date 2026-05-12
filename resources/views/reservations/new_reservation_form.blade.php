@extends('layouts.ui')
@section('content')

<p class="section-label">Book Your Event</p>
<h1 class="page-title">New Reservation</h1>
<p class="page-subtitle">Fill in the details below to secure your event</p>
<div class="page-divider"></div>

<div class="reservation-layout">

    {{-- FORM COLUMN --}}
    <div class="form-col">
        <form action="" method="post">
            @csrf

            {{-- Step 1: Client Info --}}
            <div class="form-section">
                <p class="form-section-label">Client Information</p>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Full Name</label>
                        <input type="text" name="client_name" class="form-control-elegant" placeholder="Your full name">
                    </div>
                    <div></div>
                </div>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Email Address</label>
                        <input type="email" name="email" class="form-control-elegant" placeholder="email@example.com">
                    </div>
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Phone Number</label>
                        <input type="text" name="phone" class="form-control-elegant" placeholder="09XXXXXXXXX">
                    </div>
                </div>

            </div>

            {{-- Step 2: Venue --}}
            <div class="form-section">
                <p class="form-section-label">Select a Venue</p>
                <input type="hidden" name="venue" id="venueInput" value="">
                <div class="select-cards-grid">
                    @php
                    $venues = [
                        ['val'=>'Garden',   'label'=>'Garden Oasis',   'sub'=>'Up to 250 guests · Outdoor', 'img'=>'images/1.png'],
                        ['val'=>'Ballroom', 'label'=>'Grand Ballroom', 'sub'=>'Up to 500 guests · Indoor',  'img'=>'images/2.png'],
                        ['val'=>'Coastal',  'label'=>'Coastal Retreat','sub'=>'Up to 300 guests · Seaside', 'img'=>'images/3.png'],
                    ];
                    @endphp
                    @foreach($venues as $v)
                    <div class="select-card venue-select-card card-elegant" data-value="{{ $v['val'] }}" onclick="selectCard(this,'venueInput')">
                        <div class="select-card-img">
                           <img src="{{ asset($v['img']) }}" alt="{{ $v['label'] }}" onerror="this.style.display='none'">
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

            {{-- Step 3: Service --}}
            <div class="form-section">
                <p class="form-section-label">Event / Service Type</p>
                <input type="hidden" name="event_type" id="serviceInput" value="">
                <div class="service-cards-grid">
                    @php
                    $services = [
                        ['val'=>'Debut',    'label'=>'Debut',    'img'=>'icons/1.png'],
                        ['val'=>'Prom',     'label'=>'Prom',     'img'=>'icons/2.png'],
                        ['val'=>'Reunion',  'label'=>'Reunion',  'img'=>'icons/5.png'],
                        ['val'=>'Meeting',  'label'=>'Meeting',  'img'=>'icons/6.png'],
                        ['val'=>'Wedding',  'label'=>'Wedding',  'img'=>'icons/3.png'],
                        ['val'=>'Birthday', 'label'=>'Birthday', 'img'=>'icons/4.png'],
                        ['val'=>'Outing',   'label'=>'Outing',   'img'=>'icons/7.png'],
                        ['val'=>'Hangout',  'label'=>'Hangout',  'img'=>'icons/8.png'],
                        ['val'=>'Other',    'label'=>'Other',    'img'=>'icons/9.png'],
                    ];
                    @endphp
                    @foreach($services as $s)
                    <div class="service-pill card-elegant {{ $s['val'] === 'Other' ? 'other-pill' : '' }}"
                         data-value="{{ $s['val'] }}"
                         onclick="selectService(this)">
                        <img src="{{ $s['img'] }}" class="service-pill-icons/1/1" alt="{{ $s['label'] }}" onerror="this.outerHTML='<span class=\'svc-icons/1/1-fb\'></span>'">
                        <span class="service-pill-label">{{ $s['label'] }}</span>
                    </div>
                    @endforeach
                </div>
                <div id="otherInput" style="display:none; margin-top:0.75rem;">
                    <textarea name="other_specification" class="form-control-elegant" placeholder="Please describe your event..." rows="3"></textarea>
                </div>
            </div>

            {{-- Step 4: Schedule --}}
            <div class="form-section">
                <p class="form-section-label">Event Schedule & Details</p>
                <div class="form-row-2">
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Event Date</label>
                        <input type="date" name="event_date" class="form-control-elegant">
                    </div>
                    <div class="form-group-elegant">
                        <label class="form-label-elegant">Event Time</label>
                        <input type="time" name="event_time" class="form-control-elegant">
                    </div>
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Number of Guests</label>
                    <input type="number" name="guest_count" class="form-control-elegant" placeholder="e.g. 100" min="1">
                </div>
                <div class="form-group-elegant">
                    <label class="form-label-elegant">Special Requests <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:0.72rem;color:var(--text-light);">(optional)</span></label>
                    <textarea name="special_requests" class="form-control-elegant" placeholder="Any special setup, decorations, or requests..."></textarea>
                </div>
                <div class="form-group-elegant" style="margin-top:0.75rem;">
                    <label class="form-label-elegant">Availability Calendar</label>
                    <div id="availCalendar" style="font-size:0.82rem; color:var(--text-light);">Loading...</div>
                </div>

            </div>

            {{-- Actions --}}
            <div style="display:flex; gap:12px; margin-top:0.5rem;">
                <button type="submit" class="btn-primary-elegant">
                    <img src="icon.png" class="btn-icons/1/1" alt="" onerror="this.style.display='none'">Save Reservation
                </button>
                <a href="/reservation/list" class="btn-secondary-elegant">Cancel</a>
            </div>
        </form>
    </div>

    {{-- SIDE SUMMARY --}}
    <div class="summary-col">
        <div class="summary-card">
            <p class="section-label" style="margin-bottom:0.25rem;">Your Selection</p>
            <h4 style="font-family:'Cormorant Garamond',serif; color:var(--teal-dark); font-size:1.2rem; margin-bottom:1.25rem;">Booking Summary</h4>
            <div class="summary-item"><span class="summary-key">Venue</span><span class="summary-val" id="sumVenue">—</span></div>
            <div class="summary-item"><span class="summary-key">Service</span><span class="summary-val" id="sumService">—</span></div>
            <div class="summary-divider"></div>
            <p style="font-size:0.78rem;color:var(--text-light);line-height:1.6;">Your booking will be confirmed within 24 hours. You'll receive a confirmation by email.</p>
        </div>
    </div>
</div>

<style>
    .reservation-layout { display: grid; grid-template-columns: 1fr 280px; gap: 2rem; align-items: start; }
    .form-col {}
    .form-section { background: var(--warm-white); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; margin-bottom: 1.25rem; }
    .form-section-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--teal); margin-bottom: 1rem; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    /* VENUE SELECT CARDS */
    .select-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; }
    .select-card { cursor: pointer; transition: all 0.2s; }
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

    /* SERVICE PILLS */
    .service-cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.65rem; }
    .service-pill { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 0.9rem 0.5rem; text-align: center; cursor: pointer; }
    .service-pill.selected { border-color: var(--teal) !important; background: rgba(45,125,125,0.05); }
    .service-pill-icons/1/1 { width: 28px; height: 28px; object-fit: contain; }
    .svc-icons/1/1-fb { width: 28px; height: 28px; background: linear-gradient(135deg, var(--teal-light), var(--rose)); border-radius: 50%; display: block; }
    .service-pill-label { font-size: 0.78rem; font-weight: 600; color: var(--text-mid); letter-spacing: 0.04em; }
    .service-pill.selected .service-pill-label { color: var(--teal-dark); }

    /* SUMMARY */
    .summary-card { background: var(--warm-white); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; position: sticky; top: 90px; }
    .summary-item { display: flex; justify-content: space-between; align-items: baseline; padding: 0.5rem 0; border-bottom: 1px solid var(--cream-dark); }
    .summary-key { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-light); }
    .summary-val { font-size: 0.85rem; color: var(--teal-dark); font-weight: 500; }
    .summary-divider { height: 1px; background: var(--border); margin: 1rem 0; }
    .btn-icons/1/1 { width: 14px; height: 14px; object-fit: contain; opacity: 0.85; }

    @media (max-width: 900px) {
        .reservation-layout { grid-template-columns: 1fr; }
        .summary-col { order: -1; }
        .select-cards-grid { grid-template-columns: repeat(3, 1fr); }
        .summary-card { position: static; }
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
        const parent = el.parentElement;
        parent.querySelectorAll('.select-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById(inputId).value = el.dataset.value;
        if (inputId === 'venueInput') document.getElementById('sumVenue').textContent = el.querySelector('.select-card-name')?.textContent || el.dataset.value;
    }
    function selectService(el) {
        const parent = el.parentElement;
        parent.querySelectorAll('.service-pill').forEach(c => c.classList.remove('selected'));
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

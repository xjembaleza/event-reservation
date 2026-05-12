@extends('layouts.ui')
@section('content')

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

{{-- HERO --}}
<div class="hero-section">
    <div class="hero-bg">
        <img src="image.jpeg" alt="Venue" class="hero-img" onerror="this.style.display='none'">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
        <p class="section-label" style="color:var(--rose-light);">Hala!</p>
        <h1 class="hero-title">Gagi May Event Pala</h1>
        <p class="hero-subtitle">We offer premium event reservation services for your most memorable occasions. Choose from stunning venues and exclusive event types tailored just for you.</p>
        <div class="hero-actions">
            <a href="/reservation/new" class="btn-primary-elegant">
                <img src="icon.png" class="btn-icons/1" alt="" onerror="this.style.display='none'">Book Now
            </a>
            <a href="/venues" class="btn-outline-teal" style="border-color:rgba(255,255,255,0.5);color:#fff !important;">
                <img src="icon.png" class="btn-icons/1" alt="" onerror="this.style.display='none'">View Venues
            </a>
        </div>
    </div>
</div>

{{-- EVENT TYPES --}}
<div style="margin-top:3rem;">
    <p class="section-label">What We Offer</p>
    <h2 class="page-title">Event Services</h2>
    <div class="page-divider"></div>
    <div class="services-grid">    
        @php
        $services = [
            ['name'=>'Debut',    'desc'=>'Celebrate a young woman\'s 18th birthday in elegant style with cotillion arrangements.', 'img'=>'icons/1.png'],
            ['name'=>'Prom',     'desc'=>'The perfect prom experience with stunning backdrops, dance floors, and memories.', 'img'=>'icons/2.png'],
            ['name'=>'Wedding',  'desc'=>'Your dream wedding brought to life with breathtaking setups and romantic ambiance.', 'img'=>'icons/5.png'],
            ['name'=>'Birthday', 'desc'=>'Celebrate another year with a personalized party in a beautiful setting.', 'img'=>'icons/6.png'],
            ['name'=>'Reunion',  'desc'=>'Reconnect with family and friends in a warm and welcoming atmosphere.', 'img'=>'icons/3.png'],
            ['name'=>'Meeting',  'desc'=>'Professional corporate events with full AV support and executive setup.', 'img'=>'icons/4.png'],
            ['name'=>'Outing',   'desc'=>'Fun group excursions and team-building events tailored for your group.', 'img'=>'icons/7.png'],
            ['name'=>'Hangout',  'desc'=>'Casual gatherings and social events in our stylish, relaxed spaces.', 'img'=>'icons/8.png'],
            ['name'=>'Other',    'desc'=>'Have something unique in mind? We\'ll tailor the perfect experience for you.', 'img'=>'icons/9.png'],
        ];
        @endphp
        @foreach($services as $s)
        <div class="service-card card-elegant">
            <div class="service-icons/1-wrap">
                <img src="{{ $s['img'] }}" class="service-icons/1" alt="{{ $s['name'] }}" onerror="this.outerHTML='<span class=\'service-icons/1-fallback\'></span>'">
            </div>
            <h5 class="service-name">{{ $s['name'] }}</h5>
            <p class="service-desc">{{ $s['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- VENUES PREVIEW --}}
<div style="margin-top:3.5rem;">
    <p class="section-label">Our Spaces</p>
    <h2 class="page-title">Venue Highlights</h2>
    <div class="page-divider"></div>
    <div class="venues-row">
        @php
        $venues = [
            ['name'=>'Garden Oasis',   'cap'=>'Up to 250 guests', 'tag'=>'Outdoor', 'best'=>'Debut, Wedding, Reunion'],
            ['name'=>'Grand Ballroom', 'cap'=>'Up to 500 guests', 'tag'=>'Indoor',  'best'=>'Prom, Wedding, Meeting'],
            ['name'=>'Coastal Retreat','cap'=>'Up to 300 guests', 'tag'=>'Seaside', 'best'=>'Debut, Birthday, Outing'],
        ];
        @endphp
        @foreach($venues as $v)
        <div class="venue-preview card-elegant" onclick="location.href='/venues'">
            <div class="venue-preview-img">
                <img src="image.jpeg" alt="{{ $v['name'] }}" onerror="this.style.display='none'">
                <span class="venue-preview-tag">{{ $v['tag'] }}</span>
            </div>
            <div class="venue-preview-body">
                <h5 class="venue-preview-name">{{ $v['name'] }}</h5>
                <p class="venue-preview-detail"><strong>Capacity:</strong> {{ $v['cap'] }}</p>
                <p class="venue-preview-detail"><strong>Best for:</strong> {{ $v['best'] }}</p>
                <a href="/reservation/new" class="btn-outline-teal" style="margin-top:8px;">Book This Venue</a>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div style="text-align:center; margin-top:3rem; padding: 2.5rem; background: var(--warm-white); border-radius: 12px; border: 1px solid var(--border);">
    <p class="section-label">Ready to Begin?</p>
    <h2 class="page-title" style="margin-bottom:0.75rem;">Book Your Perfect Event</h2>
    <p style="color:var(--text-light); font-size:0.9rem; margin-bottom:1.5rem; max-width:480px; margin-left:auto; margin-right:auto;">Fill out a quick reservation form and our team will confirm your booking within 24 hours.</p>
    <a href="/reservation/new" class="btn-primary-elegant" style="font-size:0.85rem; padding:12px 32px;">
        <img src="icons/1.png" class="btn-icons/1" alt="" onerror="this.style.display='none'">Make a Reservation
    </a>
</div>

<style>




    .section-label {font-family: 'Inter', serif;font-size: 2rem;  color: rgb(9, 70, 58); }
    /* HERO */
    .hero-section { position: relative; border-radius: 16px; overflow: hidden; min-height: 400px; display: flex; align-items: flex-end; margin-bottom: 0; }
    .hero-bg { position: absolute; inset: 0; }
    .hero-img { width: 100%; height: 100%; object-fit: cover; }
    .hero-overlay { position: absolute; inset: 0; background: radial-gradient(to top, rgba(67, 88, 182, 0.92) 0%, rgba(31,92,92,0.5) 50%, rgba(31,92,92,0.2) 100%); }
    .hero-content { position: relative; z-index: 1; padding: 3rem; }
    .hero-title { font-family: 'Poppins'; font-size: 5rem; font-weight: 600; color: rgb(9, 70, 58); line-height: 1.1; margin-bottom: 0.75rem; }
    .hero-subtitle { font-family: 'Inter'; color: rgba(9, 70, 58,); font-size: 1.25rem; max-width: 520px; margin-bottom: 1.5rem; line-height: 1.6; }
    .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-icon { width: 14px; height: 14px; object-fit: contain; opacity: 0.8; }

    /* SERVICES */
    .services-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
    .service-card { padding: 1.5rem 1.25rem; text-align: center; }
    .service-icon-wrap { width: 52px; height: 52px; background: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem; border: 1px solid var(--border); }
    .service-icon { width: 28px; height: 28px; object-fit: contain; }
    .service-icon-fallback { width: 28px; height: 28px; background: linear-gradient(135deg, var(--teal-light), var(--rose)); border-radius: 50%; display: block; }
    .service-name { font-family: 'Cormorant Garamond', serif; font-size: 1.05rem; font-weight: 600; color: var(--teal-dark); margin-bottom: 0.4rem; }
    .service-desc { font-size: 0.78rem; color: var(--text-light); line-height: 1.5; margin: 0; }

    /* VENUES PREVIEW */
    .venues-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem; }
    .venue-preview { }
    .venue-preview-img { position: relative; height: 180px; overflow: hidden; background: var(--cream-dark); }
    .venue-preview-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
    .venue-preview:hover .venue-preview-img img { transform: scale(1.05); }
    .venue-preview-tag { position: absolute; top: 12px; left: 12px; background: rgba(31,92,92,0.85); color: #fff; font-size: 0.68rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; }
    .venue-preview-body { padding: 1.25rem; }
    .venue-preview-name { font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-weight: 600; color: var(--teal-dark); margin-bottom: 0.5rem; }
    .venue-preview-detail { font-size: 0.8rem; color: var(--text-light); margin-bottom: 0.25rem; }
    .venue-preview-detail strong { color: var(--text-mid); font-weight: 600; }

    @media (max-width: 600px) {
        .hero-content { padding: 2rem 1.5rem; }
        .hero-title { font-size: 2rem; }
        .services-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@extends('layouts.ui')
@section('content')

<p class="section-label">Our Spaces</p>
<h1 class="page-title">Our Venues</h1>
<p class="page-subtitle">Three exclusive settings, each designed for a different kind of magical experience</p>
<div class="page-divider"></div>

@php
$venues = [
    [
        'num'  => '01',
        'name' => 'Garden Oasis',
        'tag'  => 'Outdoor',
        'desc' => 'Surrounded by lush greenery and blooming flowers, our garden venue provides a naturally elegant setting. The open landscape and fresh air make it an ideal backdrop for sophisticated and intimate celebrations.',
        'features' => ['Capacity: Up to 250 guests','Natural landscape & floral setup','Gazebo & walkway included','Best for: Debut, Wedding, Reunion'],
        'img'  => 'images/1.png',
    ],
    [
        'num'  => '02',
        'name' => 'Grand Ballroom',
        'tag'  => 'Indoor',
        'desc' => 'Our grand ballroom is the epitome of elegance. Fully air-conditioned with high ceilings, crystal chandeliers, and a large dance floor — perfect for formal proms, wedding receptions, and grand debut celebrations.',
        'features' => ['Capacity: Up to 500 guests','Fully air-conditioned','Sound system & stage included','Best for: Prom, Wedding, Meeting'],
        'img'  => 'images/2.png',
    ],
    [
        'num'  => '03',
        'name' => 'Coastal Retreat',
        'tag'  => 'Seaside',
        'desc' => 'Experience the magic of celebrating by the sea. Our coastal venue offers a breathtaking open-air setting with natural ocean breeze, sunset views, and a serene atmosphere perfect for intimate events.',
        'features' => ['Capacity: Up to 300 guests','Open-air with tent option','Beachfront access included','Best for: Debut, Birthday, Outing'],
        'img'  => 'images/3.png',
    ],
];
@endphp

<div class="venues-list">
@foreach($venues as $v)
<div class="venue-card card-elegant">
    <div class="venue-card-img-col">
        <img src="{{ $v['img'] }}" alt="{{ $v['name'] }}" class="venue-card-img" onerror="this.parentElement.style.background='var(--cream-dark)'">
        <div class="venue-num-badge">{{ $v['num'] }}</div>
        <span class="venue-tag">{{ $v['tag'] }}</span>
    </div>
    <div class="venue-card-body">
        <h3 class="venue-name">{{ $v['name'] }}</h3>
        <p class="venue-desc">{{ $v['desc'] }}</p>
        <ul class="venue-features">
            @foreach($v['features'] as $f)
            <li>
                <span class="feat-check">
                    <img src="icon.png" alt="" onerror="this.outerHTML='✓'">
                </span>
                {{ $f }}
            </li>
            @endforeach
        </ul>
        <a href="/reservation/new" class="btn-primary-elegant" style="margin-top:1rem;">
            <img src="icon.png" class="btn-icon" alt="" onerror="this.style.display='none'">Book This Venue
        </a>
    </div>
</div>
@endforeach
</div>

<style>
    .venues-list { display: flex; flex-direction: column; gap: 1.5rem; }
    .venue-card { display: flex; overflow: hidden; }
    .venue-card-img-col { position: relative; flex: 0 0 320px; min-height: 280px; overflow: hidden; background: var(--cream-dark); }
    .venue-card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; display: block; }
    .venue-card:hover .venue-card-img { transform: scale(1.04); }
    .venue-num-badge { position: absolute; top: 16px; left: 16px; width: 36px; height: 36px; background: rgba(31,92,92,0.88); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.05em; }
    .venue-tag { position: absolute; bottom: 16px; left: 16px; background: rgba(196,149,122,0.9); color: #fff; font-size: 0.68rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; }
    .venue-card-body { flex: 1; padding: 2rem 2rem 1.75rem; display: flex; flex-direction: column; }
    .venue-name { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 600; color: var(--teal-dark); margin-bottom: 0.6rem; }
    .venue-desc { font-size: 0.88rem; color: var(--text-mid); line-height: 1.65; margin-bottom: 1rem; }
    .venue-features { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 0.35rem 1rem; }
    .venue-features li { display: flex; align-items: flex-start; gap: 7px; font-size: 0.82rem; color: var(--text-mid); }
    .feat-check { width: 18px; height: 18px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
    .feat-check img { width: 14px; height: 14px; object-fit: contain; }
    .btn-icon { width: 14px; height: 14px; object-fit: contain; opacity: 0.8; }
    @media (max-width: 768px) {
        .venue-card { flex-direction: column; }
        .venue-card-img-col { flex: none; height: 220px; }
        .venue-features { grid-template-columns: 1fr; }
        .venue-card-body { padding: 1.25rem; }
    }
</style>
@endsection

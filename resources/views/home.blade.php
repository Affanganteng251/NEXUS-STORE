@extends('layouts.app')

@section('content')

@php
$gameImages = [
    'Mobile Legends' => '/images/ml.jpg',
    'Free Fire'      => '/images/ff.png',
    'Genshin Impact' => '/images/gensin.jpg',
    'PUBG Mobile'    => '/images/pubg.webp',
    'Valorant'       => '/images/valorant.png',
    'Roblox'         => '/images/roblox.jpg',
];

$gameDeveloper = [
    'Mobile Legends' => 'Moonton',
    'Free Fire'      => 'Garena',
    'Genshin Impact' => 'HoYoverse',
    'PUBG Mobile'    => 'Tencent Games',
    'Valorant'       => 'Riot Games',
    'Roblox'         => 'Roblox Corporation',
];

$gameColors = [
    'Mobile Legends' => 'linear-gradient(135deg,#1a3a5c,#0e2340)',
    'Free Fire'      => 'linear-gradient(135deg,#3a1a0e,#1e0a00)',
    'Genshin Impact' => 'linear-gradient(135deg,#1a2a3a,#0a1525)',
    'PUBG Mobile'    => 'linear-gradient(135deg,#2a2a1a,#141408)',
    'Valorant'       => 'linear-gradient(135deg,#3a1a1a,#200a0a)',
    'Roblox'         => 'linear-gradient(135deg,#2a1a3a,#14082a)',
];
@endphp

<div class="container-fluid px-0 mb-4">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner" style="background:#000;">
            <div class="carousel-item active">
                <img src="/images/banner.png" class="d-block w-100" alt="Banner 1"
                     style="max-height:420px;width:100%;object-fit:contain;object-position:center;">
            </div>
            <div class="carousel-item">
                <img src="/images/Sultan.png" class="d-block w-100" alt="Banner Sultan"
                     style="max-height:420px;width:100%;object-fit:contain;object-position:center;">
            </div>
            <div class="carousel-item">
                <img src="/images/Qris.png" class="d-block w-100" alt="Banner QRIS"
                     style="max-height:420px;width:100%;object-fit:contain;object-position:center;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>

<div class="container" style="max-width:1200px;">

    @if(request('search'))
    <div class="mb-3">
        <div class="d-flex align-items-center gap-2 p-3 rounded-3"
             style="background:#1e2a3a;border:1px solid #2d3d50;">
            <span style="color:#aaa;">Hasil pencarian untuk:</span>
            <span class="fw-bold text-white">"{{ request('search') }}"</span>
            <a href="{{ route('home') }}" class="ms-auto btn btn-sm"
               style="background:#1e1e2e;border:1px solid #ff4444;color:#ff4444;">
                ✕ Hapus Filter
            </a>
        </div>
        @if($products->isEmpty())
        <div class="text-center py-5" style="color:#aaa;">
            <div style="font-size:3rem;">🔍</div>
            <p>Game "<strong style="color:#fff;">{{ request('search') }}</strong>" tidak ditemukan.</p>
        </div>
        @endif
    </div>
    @endif

    <div class="mb-5">
        <div class="d-flex align-items-center gap-2 mb-1">
            <span style="font-size:1.2rem;">🔥</span>
            <h5 class="fw-bold mb-0 text-white" style="letter-spacing:1px;">TRENDING</h5>
        </div>
        <p style="color:#888;font-size:0.83rem;margin-bottom:1rem;">
            Berikut adalah beberapa produk yang paling populer saat ini.
        </p>

        <div class="row g-3">
            @foreach($products as $game => $items)
            @php
                $firstProduct = $items->first();
            @endphp
            <div class="col-md-4 col-6">
                <a href="{{ route('orders.create', $firstProduct) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 trending-card"
                         style="background:{{ $gameColors[$game] ?? 'linear-gradient(135deg,#1e2a3a,#16213e)' }};
                                border:1px solid #2d3d50;transition:all .25s;cursor:pointer;">
                        @if(isset($gameImages[$game]))
                        <img src="{{ $gameImages[$game] }}" alt="{{ $game }}"
                             style="width:56px;height:56px;border-radius:12px;object-fit:cover;flex-shrink:0;
                                    box-shadow:0 4px 12px rgba(0,0,0,0.5);">
                        @else
                        <div style="width:56px;height:56px;border-radius:12px;background:#2d3d50;
                                    flex-shrink:0;display:flex;align-items:center;justify-content:center;
                                    font-size:1.5rem;">💎</div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="fw-bold text-white" style="font-size:0.95rem;">{{ $game }}</div>
                            <div style="color:#aaa;font-size:0.78rem;">{{ $gameDeveloper[$game] ?? ($items->count().' Paket') }}</div>
                        </div>
                        <div style="color:#ffd200;font-size:1.3rem;font-weight:700;">›</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

</div>

<style>
.trending-card:hover {
    border-color: #ffd200 !important;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(255,210,0,0.15);
}
#bannerCarousel .carousel-indicators [data-bs-target] {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255,255,255,0.5);
    border: none;
    margin: 0 4px;
}
#bannerCarousel .carousel-indicators .active {
    background-color: #ffd200;
}
</style>

@endsection
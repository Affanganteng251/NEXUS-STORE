@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn fw-bold px-4"
                style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
                ← Dashboard
            </a>
            <h4 class="fw-bold text-white mb-0">🎮 Kelola Game</h4>
            <small style="color:#aaa;">Daftar semua game yang tersedia di toko</small>
        </div>
        <a href="{{ route('admin.games.create') }}" class="btn fw-bold px-4"
           style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
            + Tambah Game
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success rounded-3 mb-4" style="background:#1a3a1a;border:1px solid #2d6a2d;color:#5cb85c;">
        {{ session('success') }}
    </div>
    @endif

    <div class="row g-3">
        @forelse($games as $game)
        <div class="col-md-4 col-sm-6">
            <div class="rounded-3 overflow-hidden" style="background:#1a1a2e;border:1px solid #2d2d4e;">

                {{-- Header warna game --}}
                <div class="p-3 d-flex align-items-center gap-3"
                     style="background:{{ $game->color_gradient ?? 'linear-gradient(135deg,#1e2a3a,#16213e)' }}">
                    @if($game->image)
                    <img src="{{ $game->image }}" alt="{{ $game->name }}"
                         style="width:52px;height:52px;border-radius:10px;object-fit:cover;flex-shrink:0;">
                    @else
                    <div style="width:52px;height:52px;border-radius:10px;background:#2d3d50;
                                display:flex;align-items:center;justify-content:center;font-size:1.5rem;">💎</div>
                    @endif
                    <div>
                        <div class="fw-bold text-white">{{ $game->name }}</div>
                        <small style="color:#ccc;">{{ $game->developer ?? '-' }}</small>
                    </div>
                    <span class="ms-auto badge rounded-pill"
                          style="background:{{ $game->is_active ? '#22c55e' : '#ef4444' }};font-size:.7rem;">
                        {{ $game->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="p-3" style="color:#aaa;font-size:.85rem;">
                    <div class="d-flex justify-content-between py-1">
                        <span>Jumlah Produk</span>
                        <span class="text-white fw-bold">{{ $game->products_count }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Server ID</span>
                        <span class="text-white fw-bold">{{ $game->has_server_id ? 'Ya' : 'Tidak' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Gambar Kartu</span>
                        <span class="text-white fw-bold">{{ $game->image ? '✅' : '❌' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Gambar Item</span>
                        <span class="text-white fw-bold">{{ $game->item_image ? '✅' : '❌' }}</span>
                    </div>
                </div>

                {{-- Aksi --}}
                <div class="px-3 pb-3 d-flex gap-2">
                    <a href="{{ route('admin.games.edit', $game) }}"
                       class="btn btn-sm flex-grow-1 fw-bold"
                       style="background:#2d2d4e;color:#fff;border:1px solid #3d3d5e;">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('admin.games.destroy', $game) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus game {{ $game->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm fw-bold"
                                style="background:#3a1a1a;color:#ff6b6b;border:1px solid #5a2a2a;">
                            🗑️
                        </button>
                    </form>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5" style="color:#aaa;">
            <div style="font-size:3rem;">🎮</div>
            <p>Belum ada game. <a href="{{ route('admin.games.create') }}" style="color:#ffa500;">Tambah sekarang</a></p>
        </div>
        @endforelse
    </div>

</div>
@endsection
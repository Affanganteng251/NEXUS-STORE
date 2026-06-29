@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:700px;">

    <div class="mb-4">
        <a href="{{ route('admin.games.index') }}" style="color:#aaa;text-decoration:none;">← Kembali</a>
        <h4 class="fw-bold text-white mt-2 mb-0">✏️ Edit Game: {{ $game->name }}</h4>
    </div>

    @if($errors->any())
    <div class="alert rounded-3 mb-4" style="background:#3a1a1a;border:1px solid #5a2a2a;color:#ff6b6b;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.games.update', $game) }}" method="POST">
        @csrf @method('PUT')

        <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Informasi Game</h6>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Nama Game <span style="color:#ff6b6b;">*</span></label>
                <input type="text" name="name" value="{{ old('name', $game->name) }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: Mobile Legends" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Developer</label>
                <input type="text" name="developer" value="{{ old('developer', $game->developer) }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: Moonton">
            </div>
        </div>

        <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Gambar & Tampilan</h6>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Path Gambar Kartu (Home)</label>
                <input type="text" name="image" value="{{ old('image', $game->image) }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: /images/ml.jpg">
                @if($game->image)
                <div class="mt-2 d-flex align-items-center gap-2">
                    <img src="{{ $game->image }}" style="height:40px;border-radius:6px;object-fit:cover;" onerror="this.style.display='none'">
                    <small style="color:#aaa;">Preview gambar saat ini</small>
                </div>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Path Gambar Item (Halaman Order)</label>
                <input type="text" name="item_image" value="{{ old('item_image', $game->item_image) }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: /images/diamondml.png">
                @if($game->item_image)
                <div class="mt-2 d-flex align-items-center gap-2">
                    <img src="{{ $game->item_image }}" style="height:40px;border-radius:6px;object-fit:cover;" onerror="this.style.display='none'">
                    <small style="color:#aaa;">Preview gambar item saat ini</small>
                </div>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Warna Gradient Kartu</label>
                <input type="text" name="color_gradient" id="gradient_input"
                       value="{{ old('color_gradient', $game->color_gradient) }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="linear-gradient(135deg,#1a3a5c,#0e2340)">
                <div id="gradient_preview" class="mt-2 rounded-2"
                     style="height:36px;background:{{ old('color_gradient', $game->color_gradient) }};border:1px solid #2d2d4e;"></div>
            </div>
        </div>

        <div class="rounded-3 p-4 mb-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Pengaturan</h6>

            <div class="d-flex align-items-center gap-3 mb-3">
                <input type="hidden" name="has_server_id" value="0">
                <input type="checkbox" name="has_server_id" value="1" id="has_server_id"
                       {{ old('has_server_id', $game->has_server_id) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#ffa500;">
                <label for="has_server_id" class="text-white mb-0">
                    Game ini membutuhkan <strong>Server ID</strong>
                    <small class="d-block" style="color:#aaa;font-weight:400;">Aktifkan jika pemain perlu memasukkan Server ID saat order.</small>
                </label>
            </div>

            <div class="d-flex align-items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', $game->is_active) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#ffa500;">
                <label for="is_active" class="text-white mb-0">
                    Game <strong>Aktif</strong>
                    <small class="d-block" style="color:#aaa;font-weight:400;">Game akan tampil di halaman utama toko.</small>
                </label>
            </div>
        </div>

        {{-- Daftar Produk / Harga Diamond --}}
        <div class="rounded-3 p-4 mb-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">💎 Harga Diamond / Item</h6>
           <div id="products-wrapper">
            @forelse($game->products as $i => $product)
            <div class="rounded-3 p-3 mb-2 product-row" style="background:#0d1117;border:1px solid #2d2d4e;">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Nama Produk</label>
                        <input type="text" name="products[{{ $i }}][name]"
                               value="{{ old("products.$i.name", $product->name) }}"
                               class="form-control form-control-sm"
                               style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
                        <input type="hidden" name="products[{{ $i }}][id]" value="{{ $product->id }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Jumlah Diamond</label>
                        <input type="number" name="products[{{ $i }}][diamond_amount]"
                               value="{{ old("products.$i.diamond_amount", $product->diamond_amount) }}"
                               class="form-control form-control-sm"
                               style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Harga (Rp)</label>
                        <input type="number" name="products[{{ $i }}][price]"
                               value="{{ old("products.$i.price", (int)$product->price) }}"
                               class="form-control form-control-sm"
                               style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
                    </div>
                    <div class="col-md-2 d-flex align-items-end justify-content-between">
                        <div class="form-check mb-1">
                            <input type="hidden" name="products[{{ $i }}][is_active]" value="0">
                            <input type="checkbox" name="products[{{ $i }}][is_active]" value="1"
                                   id="prod_active_{{ $i }}"
                                   {{ $product->is_active ? 'checked' : '' }}
                                   style="accent-color:#ffa500;">
                            <label for="prod_active_{{ $i }}" style="color:#aaa;font-size:.8rem;">Aktif</label>
                        </div>
                        <button type="button" onclick="hapusProduct(this, {{ $product->id }})"
                                class="btn btn-sm mb-1" style="background:#3a1a1a;border:1px solid #5a2a2a;color:#ff6b6b;">
                            🗑
                        </button>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>

        {{-- Input hapus produk --}}
        <div id="delete-inputs"></div>

        <button type="button" onclick="tambahProduct()"
                class="btn fw-bold px-4 mb-3"
                style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
            + Tambah Item
        </button>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn fw-bold px-5 py-2"
                    style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('admin.games.index') }}" class="btn fw-bold px-4 py-2"
               style="background:#1e1e3a;border:1px solid #2d2d4e;color:#fff;">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
let productIndex = {{ $game->products->count() }};

function tambahProduct() {
    const i = productIndex++;
    const html = `
    <div class="rounded-3 p-3 mb-2 product-row" style="background:#0d1117;border:1px solid #2d2d4e;">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Nama Produk</label>
                <input type="text" name="products[${i}][name]" placeholder="contoh: 86 Diamond"
                       class="form-control form-control-sm"
                       style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
                <input type="hidden" name="products[${i}][id]" value="new">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Jumlah Diamond</label>
                <input type="number" name="products[${i}][diamond_amount]" placeholder="86"
                       class="form-control form-control-sm"
                       style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1" style="color:#aaa;font-size:.8rem;">Harga (Rp)</label>
                <input type="number" name="products[${i}][price]" placeholder="15000"
                       class="form-control form-control-sm"
                       style="background:#1a1a2e;border:1px solid #3d3d5e;color:#fff;">
            </div>
            <div class="col-md-2 d-flex align-items-end justify-content-between">
                <div class="form-check mb-1">
                    <input type="hidden" name="products[${i}][is_active]" value="0">
                    <input type="checkbox" name="products[${i}][is_active]" value="1"
                           id="prod_active_${i}" checked style="accent-color:#ffa500;">
                    <label for="prod_active_${i}" style="color:#aaa;font-size:.8rem;">Aktif</label>
                </div>
                <button type="button" onclick="hapusProduct(this, 'new')"
                        class="btn btn-sm mb-1" style="background:#3a1a1a;border:1px solid #5a2a2a;color:#ff6b6b;">
                    🗑
                </button>
            </div>
        </div>
    </div>`;
    document.getElementById('products-wrapper').insertAdjacentHTML('beforeend', html);
}

function hapusProduct(btn, id) {
    btn.closest('.product-row').remove();
    if (id !== 'new') {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'delete_products[]';
        input.value = id;
        document.getElementById('delete-inputs').appendChild(input);
    }
}
</script>
@endsection
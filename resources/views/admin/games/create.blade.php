@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width:700px;">

    <div class="mb-4">
        <a href="{{ route('admin.games.index') }}" style="color:#aaa;text-decoration:none;">← Kembali</a>
        <h4 class="fw-bold text-white mt-2 mb-0">➕ Tambah Game Baru</h4>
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

    <form action="{{ route('admin.games.store') }}" method="POST">
        @csrf

        <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Informasi Game</h6>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Nama Game <span style="color:#ff6b6b;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: Mobile Legends" required>
                <small style="color:#aaa;">Harus unik, sesuai nama game yang akan tampil di toko.</small>
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Developer</label>
                <input type="text" name="developer" value="{{ old('developer') }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: Moonton">
            </div>
        </div>

        <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Gambar & Tampilan</h6>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Path Gambar Kartu (Home)</label>
                <input type="text" name="image" value="{{ old('image') }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: /images/ml.jpg">
                <small style="color:#aaa;">Gambar yang tampil di kartu game pada halaman utama.</small>
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Path Gambar Item (Halaman Order)</label>
                <input type="text" name="item_image" value="{{ old('item_image') }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="contoh: /images/diamondml.png">
                <small style="color:#aaa;">Gambar diamond/item yang tampil di halaman pilih nominal.</small>
            </div>

            <div class="mb-3">
                <label class="form-label text-white fw-bold">Warna Gradient Kartu</label>
                <input type="text" name="color_gradient" value="{{ old('color_gradient', 'linear-gradient(135deg,#1e2a3a,#16213e)') }}" class="form-control"
                       style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="linear-gradient(135deg,#1a3a5c,#0e2340)">
                <small style="color:#aaa;">Format CSS gradient untuk warna latar kartu game.</small>
                {{-- Preview warna --}}
                <div id="gradient_preview" class="mt-2 rounded-2"
                     style="height:36px;background:{{ old('color_gradient', 'linear-gradient(135deg,#1e2a3a,#16213e)') }};border:1px solid #2d2d4e;"></div>
            </div>
        </div>

        <div class="rounded-3 p-4 mb-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <h6 class="fw-bold text-white mb-3">Pengaturan</h6>

            <div class="d-flex align-items-center gap-3 mb-3">
                <input type="hidden" name="has_server_id" value="0">
                <input type="checkbox" name="has_server_id" value="1" id="has_server_id"
                       {{ old('has_server_id') ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#ffa500;">
                <label for="has_server_id" class="text-white mb-0">
                    Game ini membutuhkan <strong>Server ID</strong>
                    <small class="d-block" style="color:#aaa;font-weight:400;">Aktifkan jika pemain perlu memasukkan Server ID saat order (seperti Mobile Legends).</small>
                </label>
            </div>

            <div class="d-flex align-items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', true) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#ffa500;">
                <label for="is_active" class="text-white mb-0">
                    Game <strong>Aktif</strong>
                    <small class="d-block" style="color:#aaa;font-weight:400;">Game akan tampil di halaman utama toko.</small>
                </label>
            </div>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn fw-bold px-5 py-2"
                    style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
                💾 Simpan Game
            </button>
            <a href="{{ route('admin.games.index') }}" class="btn fw-bold px-4 py-2"
               style="background:#1e1e3a;border:1px solid #2d2d4e;color:#fff;">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
// Preview gradient saat diketik
document.querySelector('input[name="color_gradient"]').addEventListener('input', function() {
    document.getElementById('gradient_preview').style.background = this.value;
});
</script>
@endsection
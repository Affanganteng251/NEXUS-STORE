@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:90vh;">
        <div class="col-md-6 col-sm-10">
            <div class="p-4 rounded-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">

                <h3 class="fw-bold text-white mb-1">Daftar</h3>
                <p style="color:#aaa;font-size:0.9rem;" class="mb-4">Masukkan informasi pendaftaran yang valid.</p>

                @if($errors->any())
                <div class="alert alert-danger py-2" style="font-size:0.85rem;">
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nama lengkap & Username --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Nama lengkap</label>
                            <input type="text" name="name" class="form-control py-3"
                                   style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;"
                                   placeholder="Nama lengkap" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Username</label>
                            <input type="text" name="username" class="form-control py-3"
                                   style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;"
                                   placeholder="Username" value="{{ old('username') }}">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Alamat email</label>
                        <input type="email" name="email" class="form-control py-3"
                               style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;"
                               placeholder="Alamat email" value="{{ old('email') }}" required>
                    </div>

                    {{-- WhatsApp --}}
                    <div class="mb-3">
                        <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Nomor whatsapp</label>
                        <div class="input-group">
                            <span class="input-group-text py-3"
                                  style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px 0 0 10px;">
                                🇮🇩
                            </span>
                            <input type="text" name="whatsapp" class="form-control py-3"
                                   style="background:#2a2a3e;border:1px solid #3d3d5e;border-left:none;color:#fff;border-radius:0 10px 10px 0;"
                                   placeholder="+62" value="{{ old('whatsapp') }}">
                        </div>
                    </div>

                    {{-- Password & Konfirmasi --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Kata sandi</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="passInput" class="form-control py-3"
                                       style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;padding-right:44px;"
                                       placeholder="Kata sandi" required>
                                <button type="button" onclick="togglePass('passInput','eyePass')"
                                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;">
                                    <i class="ti ti-eye" id="eyePass" style="font-size:17px;"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Konfirmasi kata sandi</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation" id="passConfInput" class="form-control py-3"
                                       style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;padding-right:44px;"
                                       placeholder="Konfirmasi kata sandi" required>
                                <button type="button" onclick="togglePass('passConfInput','eyeConf')"
                                        style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;">
                                    <i class="ti ti-eye" id="eyeConf" style="font-size:17px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Syarat & Ketentuan --}}
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" style="color:#aaa;font-size:0.85rem;" for="agree">
                            Saya setuju dengan
                            <a href="#" style="color:#ffa500;text-decoration:none;">Syarat dan Ketentuan</a>
                            dan
                            <a href="#" style="color:#ffa500;text-decoration:none;">Kebijakan Pribadi.</a>
                        </label>
                    </div>

                    {{-- Tombol Daftar --}}
                    <button type="submit" class="btn w-100 py-3 fw-bold mb-3"
                            style="background:linear-gradient(135deg,#ffa500,#ff6b00);border:none;color:#000;border-radius:10px;font-size:1rem;">
                        <i class="ti ti-user-plus me-2"></i> Daftar
                    </button>

                    <p class="text-center mb-3" style="color:#aaa;font-size:0.9rem;">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" style="color:#ffa500;text-decoration:none;font-weight:600;">Masuk</a>
                    </p>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <hr style="flex:1;border-color:#3d3d5e;">
                        <span style="color:#aaa;font-size:0.85rem;">Atau lanjutkan dengan</span>
                        <hr style="flex:1;border-color:#3d3d5e;">
                    </div>

                    <button type="button" class="btn w-100 py-3 fw-bold"
                            style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;">
                        <img src="https://www.google.com/favicon.ico" width="18" height="18" class="me-2">
                        Google
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ti ti-eye-off';
    } else {
        input.type = 'password';
        icon.className = 'ti ti-eye';
    }
}
</script>
@endsection
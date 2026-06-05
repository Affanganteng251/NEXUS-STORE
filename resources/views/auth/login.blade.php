@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:80vh;">
        <div class="col-md-5 col-sm-10">
            <div class="p-4 rounded-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">

                <h3 class="fw-bold text-white mb-1">Masuk</h3>
                <p style="color:#aaa;font-size:0.9rem;" class="mb-4">Masuk dengan akun yang telah Kamu daftarkan.</p>

                @if($errors->any())
                <div class="alert alert-danger py-2" style="font-size:0.85rem;">
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Email</label>
                        <input type="email" name="email" class="form-control py-3"
                               style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;"
                               placeholder="Username" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white fw-bold" style="font-size:0.9rem;">Kata sandi</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="passwordInput" class="form-control py-3"
                                   style="background:#2a2a3e;border:1px solid #3d3d5e;color:#fff;border-radius:10px;padding-right:48px;"
                                   placeholder="Kata sandi" required>
                            <button type="button" onclick="togglePassword()"
                                    style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;">
                                <i class="ti ti-eye" id="eyeIcon" style="font-size:18px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" style="color:#aaa;font-size:0.85rem;" for="remember">
                                Ingat aku
                            </label>
                        </div>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           style="color:#ffa500;font-size:0.85rem;text-decoration:none;">
                            Lupa kata sandi mu?
                        </a>
                        @endif
                    </div>

                    <button type="submit" class="btn w-100 py-3 fw-bold mb-3"
                            style="background:linear-gradient(135deg,#ffa500,#ff6b00);border:none;color:#000;border-radius:10px;font-size:1rem;">
                        <i class="ti ti-lock me-2"></i> Masuk
                    </button>

                    <p class="text-center mb-3" style="color:#aaa;font-size:0.9rem;">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}" style="color:#ffa500;text-decoration:none;font-weight:600;">Daftar</a>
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
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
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
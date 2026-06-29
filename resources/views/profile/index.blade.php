@extends('layouts.app')

@section('content')

<style>
    .profile-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border: 1px solid var(--border-card);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .profile-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,106,0,0.15) 0%, transparent 70%);
        pointer-events: none;
    }
    .avatar-circle {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #ff6a00, #ff8c00);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 900;
        color: #fff;
        flex-shrink: 0;
        box-shadow: 0 4px 20px rgba(255,106,0,0.4);
    }
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 20px 24px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
    .stat-icon {
        font-size: 2rem;
        margin-bottom: 8px;
        display: block;
    }
    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #ff6a00;
        line-height: 1;
        margin-bottom: 4px;
    }
    .stat-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .section-card {
        background: var(--bg-card);
        border: 1px solid var(--border-card);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-card);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .form-control-custom {
        background: var(--bg-input);
        border: 1px solid var(--border-input);
        color: var(--text-main);
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.9rem;
        width: 100%;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control-custom:focus {
        outline: none;
        border-color: #ff6a00;
        box-shadow: 0 0 0 3px rgba(255,106,0,0.15);
    }
    .form-control-custom.is-invalid {
        border-color: #dc3545;
    }
    .form-control-custom[readonly] {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .btn-submit {
        background: linear-gradient(135deg, #ff6a00, #ff8c00);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 24px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-submit:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
    .order-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-card);
        gap: 12px;
    }
    .order-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-pending   { background: rgba(255,193,7,0.15); color: #ffc107; }
    .badge-paid      { background: rgba(13,202,240,0.15); color: #0dcaf0; }
    .badge-processing{ background: rgba(13,110,253,0.15); color: #0d6efd; }
    .badge-completed { background: rgba(25,135,84,0.15);  color: #198754; }
    .badge-cancelled { background: rgba(220,53,69,0.15);  color: #dc3545; }
    .invalid-feedback-custom {
        color: #dc3545;
        font-size: 0.8rem;
        margin-top: 4px;
        display: block;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-card);
    }
    .info-row:last-child { border-bottom: none; }
    .info-row-label { font-size: 0.85rem; color: var(--text-muted); }
    .info-row-value { font-size: 0.9rem; font-weight: 600; }
</style>

<div class="container" style="max-width:860px;">

    {{-- Hero --}}
    <div class="profile-hero">
        <div class="d-flex align-items-center gap-4">
            <div class="avatar-circle">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size:1.4rem;font-weight:800;line-height:1.2;">{{ $user->name }}</div>
                <div style="font-size:0.9rem;color:var(--text-muted);margin-top:4px;">{{ $user->email }}</div>
                <div style="margin-top:8px;">
                    <span style="background:rgba(255,106,0,0.15);color:#ff6a00;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;text-transform:uppercase;">
                        {{ $user->role === 'admin' ? '⚙️ Admin' : '👤 Member' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <span class="stat-icon">💰</span>
                <div class="stat-value">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                <div class="stat-label">Total Pembelian</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <span class="stat-icon">🧾</span>
                <div class="stat-value">{{ $totalTransaksi }}</div>
                <div class="stat-label">Total Transaksi</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <span class="stat-icon">✅</span>
                <div class="stat-value">{{ $user->orders()->where('status','completed')->count() }}</div>
                <div class="stat-label">Selesai</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Kiri: Info Akun + Transaksi Terakhir --}}
        <div class="col-md-6">

            {{-- Info Akun --}}
            <div class="section-card">
                <div class="section-title">👤 Informasi Akun</div>
                <div class="info-row">
                    <span class="info-row-label">Nama</span>
                    <span class="info-row-value">{{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Email</span>
                    <span class="info-row-value" style="word-break:break-all;">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Role</span>
                    <span class="info-row-value">{{ ucfirst($user->role ?? 'member') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-row-label">Bergabung</span>
                    <span class="info-row-value">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>

            {{-- Transaksi Terakhir --}}
            <div class="section-card">
                <div class="section-title">🕐 Transaksi Terakhir</div>
                @forelse($recentOrders as $order)
                <div class="order-row">
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:0.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            {{ $order->product->name ?? '-' }}
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">
                            {{ $order->created_at->format('d M Y') }}
                        </div>
                    </div>
                    <div class="text-end" style="flex-shrink:0;">
                        <div style="font-size:0.85rem;font-weight:700;">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                        <span class="badge-status badge-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div style="text-align:center;color:var(--text-muted);padding:20px 0;font-size:0.9rem;">
                    Belum ada transaksi.
                </div>
                @endforelse

                @if($totalTransaksi > 5)
                <div style="text-align:center;margin-top:16px;">
                    <a href="{{ route('orders.index') }}" style="font-size:0.85rem;color:#ff6a00;text-decoration:none;font-weight:600;">
                        Lihat semua transaksi →
                    </a>
                </div>
                @endif
            </div>

        </div>

        {{-- Kanan: Ubah Kata Sandi --}}
        <div class="col-md-6">
            <div class="section-card">
                <div class="section-title">🔒 Ubah Kata Sandi</div>

                @if(session('success'))
                <div style="background:rgba(25,135,84,0.15);border:1px solid #198754;color:#198754;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:0.85rem;">
                    ✅ {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Kata Sandi Lama</label>
                        <input
                            type="password"
                            name="current_password"
                            class="form-control-custom {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan kata sandi lama"
                            autocomplete="current-password"
                        >
                        @error('current_password')
                            <span class="invalid-feedback-custom">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kata Sandi Baru</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control-custom {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                        >
                        @error('password')
                            <span class="invalid-feedback-custom">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control-custom"
                            placeholder="Ulangi kata sandi baru"
                            autocomplete="new-password"
                        >
                    </div>

                    <button type="submit" class="btn-submit w-100">
                        🔑 Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

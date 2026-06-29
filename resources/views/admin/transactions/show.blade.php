@extends('layouts.app')

@section('content')

@php
$statusConfig = [
    'pending'    => ['bg' => '#7c3f00', 'color' => '#fbbf24'],
    'paid'       => ['bg' => '#1e3a5f', 'color' => '#60a5fa'],
    'processing' => ['bg' => '#1e3a5f', 'color' => '#60a5fa'],
    'completed'  => ['bg' => '#14532d', 'color' => '#4ade80'],
    'cancelled'  => ['bg' => '#3a1a1a', 'color' => '#f87171'],
];
$sc = $statusConfig[$transaction->status] ?? ['bg'=>'#2d2d4e','color'=>'#fff'];
$invoiceNo = 'NSX' . $transaction->created_at->format('Ymd') . strtoupper(substr(md5($transaction->id), 0, 10));
@endphp

<div class="container py-4" style="max-width:900px;">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.transactions.index') }}" style="color:#aaa;text-decoration:none;">← Kembali</a>
            <h4 class="fw-bold text-white mt-1 mb-0">Detail Transaksi #{{ $transaction->id }}</h4>
        </div>
        <span style="padding:6px 16px;border-radius:20px;font-size:.88rem;font-weight:700;
                     background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
            {{ strtoupper($transaction->status) }}
        </span>
    </div>

    @if(session('success'))
    <div class="rounded-3 p-3 mb-4" style="background:#1a3a1a;border:1px solid #2d6a2d;color:#4ade80;">
        {{ session('success') }}
    </div>
    @endif

    <div class="row g-4">

        {{-- KIRI --}}
        <div class="col-lg-7">

            {{-- Info Pelanggan --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-3">👤 Informasi Pelanggan</div>
                <table style="width:100%;font-size:.88rem;border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;width:140px;">Nama</td>
                        <td style="padding:10px 0;color:#fff;font-weight:600;">{{ $transaction->user->name }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Email</td>
                        <td style="padding:10px 0;color:#fff;">{{ $transaction->user->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#888;">Bergabung</td>
                        <td style="padding:10px 0;color:#aaa;">
                            {{ $transaction->user->created_at->format('d M Y') }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Info Game --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-3">🎮 Informasi Akun Game</div>
                <div class="d-flex gap-3 align-items-center mb-3">
                    @php $gameModel = $transaction->product->gameRelation; @endphp
                    @if($gameModel?->image)
                    <img src="{{ $gameModel->image }}" alt="{{ $transaction->product->game }}"
                         style="width:64px;height:64px;border-radius:10px;object-fit:cover;flex-shrink:0;">
                    @else
                    <div style="width:64px;height:64px;border-radius:10px;background:#2d3d50;
                                display:flex;align-items:center;justify-content:center;font-size:1.8rem;">💎</div>
                    @endif
                    <div>
                        <div class="fw-bold text-white">{{ $transaction->product->game }}</div>
                        <div style="color:#ffa500;font-size:.85rem;">{{ $transaction->product->name }}</div>
                        <div style="color:#aaa;font-size:.8rem;">{{ $gameModel?->developer ?? '' }}</div>
                    </div>
                </div>
                <table style="width:100%;font-size:.88rem;border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;width:140px;">Game ID</td>
                        <td style="padding:10px 0;color:#fff;font-weight:600;font-family:monospace;">
                            {{ $transaction->game_id }}
                        </td>
                    </tr>
                    @if($transaction->server_id)
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Server ID</td>
                        <td style="padding:10px 0;color:#fff;font-weight:600;font-family:monospace;">
                            {{ $transaction->server_id }}
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:10px 0;color:#888;">Diamond/Item</td>
                        <td style="padding:10px 0;color:#fff;">
                            {{ number_format($transaction->product->diamond_amount) }}
                            {{ $transaction->product->name }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Rincian Pembayaran --}}
            <div class="rounded-3 p-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-3">💰 Rincian Pembayaran</div>
                <table style="width:100%;font-size:.88rem;border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Produk</td>
                        <td style="padding:10px 0;color:#fff;text-align:right;">
                            {{ $transaction->product->name }}
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Metode Pembayaran</td>
                        <td style="padding:10px 0;color:#fff;text-align:right;">
                            {{ strtoupper($transaction->payment_method ?? '-') }}
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">No. Invoice</td>
                        <td style="padding:10px 0;color:#aaa;text-align:right;font-family:monospace;font-size:.8rem;">
                            {{ $invoiceNo }}
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Tanggal Order</td>
                        <td style="padding:10px 0;color:#aaa;text-align:right;">
                            {{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:10px 0;color:#888;">Terakhir Update</td>
                        <td style="padding:10px 0;color:#aaa;text-align:right;">
                            {{ $transaction->updated_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        </td>
                    </tr>
                </table>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-2"
                     style="border-top:2px solid #2d2d4e;">
                    <span class="fw-bold text-white">Total Pembayaran</span>
                    <span style="color:#ffa500;font-weight:700;font-size:1.2rem;">
                        Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- KANAN --}}
        <div class="col-lg-5">

            {{-- Update Status --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-3">⚙️ Update Status</div>
                <form action="{{ route('admin.transactions.updateStatus', $transaction) }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">
                    <div class="mb-3">
                        <select name="status" class="form-select"
                                style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;padding:12px;">
                            @foreach(['pending','paid','processing','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $transaction->status === $s ? 'selected' : '' }}
                                    style="background:#1a1a2e;color:#fff;">
                                {{ ucfirst($s) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn w-100 fw-bold py-2"
                            style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
                        💾 Simpan Status
                    </button>
                </form>
            </div>

            {{-- Status Timeline --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-3">📋 Timeline Status</div>
                @php
                $allStatuses = ['pending','processing','completed'];
                $currentIdx  = array_search($transaction->status, $allStatuses);
                @endphp
                @foreach($allStatuses as $i => $s)
                @php
                $done   = $currentIdx !== false && $i <= $currentIdx;
                $active = $currentIdx !== false && $i === $currentIdx;
                $labels = ['pending'=>'Menunggu Pembayaran','processing'=>'Sedang Diproses','completed'=>'Selesai'];
                @endphp
                <div class="d-flex gap-3 {{ !$loop->last ? 'mb-3' : '' }}">
                    <div style="display:flex;flex-direction:column;align-items:center;">
                        <div style="width:28px;height:28px;border-radius:50%;flex-shrink:0;
                                    background:{{ $done ? '#22c55e' : '#2d2d4e' }};
                                    border:2px solid {{ $done ? '#22c55e' : '#2d2d4e' }};
                                    display:flex;align-items:center;justify-content:center;
                                    font-size:.75rem;color:#fff;font-weight:700;">
                            {{ $done ? '✓' : ($i + 1) }}
                        </div>
                        @if(!$loop->last)
                        <div style="width:2px;height:24px;background:{{ $done ? '#22c55e' : '#2d2d4e' }};margin:4px 0;"></div>
                        @endif
                    </div>
                    <div style="padding-top:4px;">
                        <div style="color:{{ $done ? '#fff' : '#555' }};font-weight:{{ $active ? '700' : '500' }};font-size:.88rem;">
                            {{ $labels[$s] }}
                        </div>
                        @if($active)
                        <div style="color:#aaa;font-size:.75rem;">Status saat ini</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Hapus --}}
            <form action="{{ route('admin.transactions.destroy', $transaction) }}" method="POST"
                  onsubmit="return confirm('Yakin hapus transaksi #{{ $transaction->id }}? Tindakan ini tidak bisa dibatalkan.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn w-100 fw-bold py-2"
                        style="background:#3a1a1a;color:#f87171;border:1px solid #5a2a2a;">
                    🗑️ Hapus Transaksi
                </button>
            </form>

        </div>
    </div>
</div>
@endsection
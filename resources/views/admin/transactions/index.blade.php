@extends('layouts.app')

@section('content')

@php
$statusConfig = [
    'pending'    => ['bg' => '#7c3f00', 'color' => '#fbbf24', 'label' => 'Pending'],
    'paid'       => ['bg' => '#1e3a5f', 'color' => '#60a5fa', 'label' => 'Paid'],
    'processing' => ['bg' => '#1e3a5f', 'color' => '#60a5fa', 'label' => 'Processing'],
    'completed'  => ['bg' => '#14532d', 'color' => '#4ade80', 'label' => 'Completed'],
    'cancelled'  => ['bg' => '#3a1a1a', 'color' => '#f87171', 'label' => 'Cancelled'],
];
@endphp

<div class="container-fluid py-4" style="max-width:1300px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-white mb-0">💳 Kelola Transaksi</h4>
            <small style="color:#aaa;">Semua riwayat transaksi pelanggan</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn fw-bold px-4"
   style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">
    ← Dashboard
</a>
    </div>

    @if(session('success'))
    <div class="rounded-3 p-3 mb-4" style="background:#1a3a1a;border:1px solid #2d6a2d;color:#4ade80;">
        {{ session('success') }}
    </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white" style="font-size:1.5rem;">{{ $stats['total'] }}</div>
                <div style="color:#aaa;font-size:.78rem;">Total</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #7c3f00;">
                <div class="fw-bold" style="font-size:1.5rem;color:#fbbf24;">{{ $stats['pending'] }}</div>
                <div style="color:#aaa;font-size:.78rem;">Pending</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #1e3a5f;">
                <div class="fw-bold" style="font-size:1.5rem;color:#60a5fa;">{{ $stats['processing'] }}</div>
                <div style="color:#aaa;font-size:.78rem;">Processing</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #14532d;">
                <div class="fw-bold" style="font-size:1.5rem;color:#4ade80;">{{ $stats['completed'] }}</div>
                <div style="color:#aaa;font-size:.78rem;">Completed</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #3a1a1a;">
                <div class="fw-bold" style="font-size:1.5rem;color:#f87171;">{{ $stats['cancelled'] }}</div>
                <div style="color:#aaa;font-size:.78rem;">Cancelled</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="rounded-3 p-3 text-center" style="background:#1a1a2e;border:1px solid #2d5a2d;">
                <div class="fw-bold" style="font-size:.92rem;color:#4ade80;">
                    Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
                </div>
                <div style="color:#aaa;font-size:.78rem;">Revenue</div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.transactions.index') }}"
          class="rounded-3 p-4 mb-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-white fw-bold" style="font-size:.83rem;">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;"
                       placeholder="Nama user / Game ID">
            </div>
            <div class="col-md-2">
                <label class="form-label text-white fw-bold" style="font-size:.83rem;">Status</label>
                <select name="status" class="form-select" style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;">
                    <option value="">Semua</option>
                    @foreach(['pending','paid','processing','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-white fw-bold" style="font-size:.83rem;">Game</label>
                <select name="game" class="form-select" style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;">
                    <option value="">Semua Game</option>
                    @foreach($games as $game)
                    <option value="{{ $game }}" {{ request('game') === $game ? 'selected' : '' }}>{{ $game }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label text-white fw-bold" style="font-size:.83rem;">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="form-control" style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;">
            </div>
            <div class="col-md-2">
                <label class="form-label text-white fw-bold" style="font-size:.83rem;">Sampai</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="form-control" style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;">
            </div>
            <div class="col-md-1 d-flex gap-2">
                <button type="submit" class="btn fw-bold w-100"
                        style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;border:none;">🔍</button>
                <a href="{{ route('admin.transactions.index') }}" class="btn"
                   style="background:#2d2d4e;color:#aaa;border:none;" title="Reset">✕</a>
            </div>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="rounded-3 overflow-hidden" style="border:1px solid #2d2d4e;">
        <div class="table-responsive">
            <table class="w-100" style="border-collapse:collapse;">
                <thead>
                    <tr style="background:#0d1117;border-bottom:1px solid #2d2d4e;">
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">ID</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">USER</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">PRODUK</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">GAME ID</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">TOTAL</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">PEMBAYARAN</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">STATUS</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">TANGGAL</th>
                        <th class="px-4 py-3" style="color:#888;font-size:.8rem;font-weight:600;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    @php $sc = $statusConfig[$trx->status] ?? ['bg'=>'#2d2d4e','color'=>'#fff']; @endphp
                    <tr style="border-bottom:1px solid #1a1a2e;background:#141428;transition:.15s;"
                        onmouseover="this.style.background='#1a1a3a'" onmouseout="this.style.background='#141428'">
                        <td class="px-4 py-3" style="color:#aaa;font-size:.85rem;">#{{ $trx->id }}</td>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-white" style="font-size:.88rem;">{{ $trx->user->name }}</div>
                            <div style="color:#aaa;font-size:.75rem;">{{ $trx->user->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-white" style="font-size:.88rem;">{{ $trx->product->name }}</div>
                            <div style="color:#aaa;font-size:.75rem;">{{ $trx->product->game }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div style="color:#fff;font-size:.85rem;font-family:monospace;">{{ $trx->game_id }}</div>
                            @if($trx->server_id)
                            <div style="color:#aaa;font-size:.75rem;">Server: {{ $trx->server_id }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-bold" style="color:#ffa500;font-size:.9rem;">
                                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="px-4 py-3" style="color:#fff;font-size:.82rem;">
                            {{ strtoupper($trx->payment_method ?? '-') }}
                        </td>
                        <td class="px-4 py-3">
                            <select onchange="updateStatus({{ $trx->id }}, this.value, this)"
                                    style="background:{{ $sc['bg'] }};color:{{ $sc['color'] }};
                                           border:none;padding:4px 10px;border-radius:20px;
                                           font-size:.78rem;font-weight:700;cursor:pointer;outline:none;">
                                @foreach(['pending','paid','processing','completed','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $trx->status === $s ? 'selected' : '' }}
                                        style="background:#1a1a2e;color:#fff;">{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-4 py-3" style="color:#aaa;font-size:.82rem;white-space:nowrap;">
                            {{ $trx->created_at->format('d/m/Y') }}<br>
                            <span style="font-size:.75rem;">{{ $trx->created_at->format('H:i') }} WIB</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.transactions.show', $trx) }}"
                                   class="btn btn-sm fw-bold"
                                   style="background:#1e3a5f;color:#60a5fa;border:none;font-size:.78rem;">Detail</a>
                                <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST"
                                      onsubmit="return confirm('Hapus transaksi #{{ $trx->id }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm"
                                            style="background:#3a1a1a;color:#f87171;border:none;font-size:.78rem;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:#aaa;">
                            <div style="font-size:2.5rem;">💳</div>
                            <p class="mt-2">Tidak ada transaksi ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="px-4 py-3 d-flex justify-content-between align-items-center"
             style="background:#0d1117;border-top:1px solid #2d2d4e;">
            <div style="color:#aaa;font-size:.83rem;">
                Menampilkan {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
            </div>
            <div>{{ $transactions->links() }}</div>
        </div>
        @endif
    </div>
</div>

<div id="toast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:9999;
     background:#22c55e;color:#fff;font-weight:700;padding:12px 24px;border-radius:12px;
     box-shadow:0 4px 20px rgba(0,0,0,0.4);font-size:.9rem;">✓ Status berhasil diperbarui</div>

<script>
const statusColors = {
    pending:    { bg:'#7c3f00', color:'#fbbf24' },
    paid:       { bg:'#1e3a5f', color:'#60a5fa' },
    processing: { bg:'#1e3a5f', color:'#60a5fa' },
    completed:  { bg:'#14532d', color:'#4ade80' },
    cancelled:  { bg:'#3a1a1a', color:'#f87171' },
};
async function updateStatus(id, status, el) {
    const res  = await fetch(`/admin/transactions/${id}/status`, {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
        body: JSON.stringify({ status })
    });
    const data = await res.json();
    if (data.success) {
        const sc = statusColors[status] || { bg:'#2d2d4e', color:'#fff' };
        el.style.background = sc.bg;
        el.style.color      = sc.color;
        const t = document.getElementById('toast');
        t.style.display = 'block';
        setTimeout(() => t.style.display = 'none', 2500);
    }
}
</script>
@endsection
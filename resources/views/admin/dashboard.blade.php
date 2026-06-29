@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')

<div class="page-header">
    <h1>📊 Dashboard</h1>
    <p>Selamat datang kembali, {{ auth()->user()->name }}! Berikut ringkasan hari ini.</p>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card" style="--card-accent:#ff6a00;--card-icon-bg:rgba(255,106,0,0.12);">
            <div class="stat-icon">💳</div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-label">Total Transaksi</div>
            <span class="stat-badge" style="background:rgba(255,106,0,0.12);color:#ff6a00;">All Time</span>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="--card-accent:#22c55e;--card-icon-bg:rgba(34,197,94,0.12);">
            <div class="stat-icon">💰</div>
            <div class="stat-value" style="font-size:1.4rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="stat-label">Total Revenue</div>
            <span class="stat-badge" style="background:rgba(34,197,94,0.12);color:#22c55e;">All Time</span>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="--card-accent:#3b82f6;--card-icon-bg:rgba(59,130,246,0.12);">
            <div class="stat-icon">🎮</div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <div class="stat-label">Total Produk</div>
            <span class="stat-badge" style="background:rgba(59,130,246,0.12);color:#3b82f6;">Aktif</span>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="--card-accent:#a855f7;--card-icon-bg:rgba(168,85,247,0.12);">
            <div class="stat-icon">👥</div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Users</div>
            <span class="stat-badge" style="background:rgba(168,85,247,0.12);color:#a855f7;">Terdaftar</span>
        </div>
    </div>
</div>

{{-- CHARTS --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="chart-card">
            <div class="chart-title">📈 Revenue 7 Hari Terakhir</div>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="chart-card">
            <div class="chart-title">🎮 Transaksi per Game</div>
            <canvas id="gameChart" height="180"></canvas>
        </div>
    </div>
</div>

{{-- RECENT ORDERS --}}
<div class="chart-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="chart-title mb-0">🕐 Transaksi Terbaru</div>
        <a href="{{ route('admin.transactions.index') }}"
           style="font-size:.8rem;color:#ff6a00;text-decoration:none;">Lihat Semua →</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Produk</th>
                <th>Game</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
            <tr>
                <td style="color:var(--text-muted);">#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->product->name }}</td>
                <td style="color:var(--text-muted);">{{ $order->product->game }}</td>
                <td style="color:#22c55e;font-weight:600;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>
                    <span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span>
                </td>
                <td>
                    <a href="{{ route('admin.transactions.show', $order) }}"
                       style="font-size:.78rem;color:#ff6a00;text-decoration:none;padding:4px 10px;border:1px solid rgba(255,106,0,0.3);border-radius:6px;">
                        Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenueLabels) !!},
        datasets: [{
            label: 'Revenue (Rp)',
            data: {!! json_encode($revenueData) !!},
            borderColor: '#ff6a00',
            backgroundColor: 'rgba(255,106,0,0.08)',
            borderWidth: 2,
            pointBackgroundColor: '#ff6a00',
            pointRadius: 4,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#6666aa' } },
            y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#6666aa',
                callback: v => 'Rp ' + (v/1000) + 'k' } }
        }
    }
});

// Game Pie Chart
const gameCtx = document.getElementById('gameChart').getContext('2d');
new Chart(gameCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($gameLabels) !!},
        datasets: [{
            data: {!! json_encode($gameData) !!},
            backgroundColor: ['#ff6a00','#3b82f6','#22c55e','#a855f7','#eab308','#ef4444'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { color: '#8888aa', font: { size: 11 }, padding: 10 }
            }
        }
    }
});
</script>
@endsection
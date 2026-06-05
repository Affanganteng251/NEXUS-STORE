@extends('layouts.app')
@section('content')

<div class="container">
    <h3 class="fw-bold mb-4">📋 My Orders</h3>
    
    @if($orders->isEmpty())
        <div class="alert alert-info">Belum ada order. <a href="{{ route('home') }}">Beli sekarang!</a></div>
    @else
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Game ID</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->product->name }}</td>
                    <td>{{ $order->game_id }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                         <span style="padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:700;
                        background:{{ $order->status === 'completed' ? '#14532d' : ($order->status === 'processing' ? '#1e3a5f' : '#7c3f00') }};
                        color:{{ $order->status === 'completed' ? '#4ade80' : ($order->status === 'processing' ? '#60a5fa' : '#fbbf24') }};">
                         {{ $order->status }}
                         </span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            {{-- Tombol Detail / Bayar Sekarang --}}
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm {{ $order->status === 'pending' ? 'btn-warning fw-bold' : 'btn-secondary' }}">
                                {{ $order->status === 'pending' ? 'Bayar Sekarang' : 'Detail' }}
                            </a>

                            {{-- Tombol Batal/Hapus (Hanya untuk pesanan Pending) --}}
                            @if($order->status === 'pending')
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger fw-bold">Batalkan</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
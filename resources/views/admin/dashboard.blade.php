@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="fw-bold mb-4">⚙️ Admin Dashboard</h3>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white text-center p-3">
                <h2>{{ $totalOrders }}</h2>
                <p class="mb-0">Total Orders</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white text-center p-3">
                <h2>{{ $totalProducts }}</h2>
                <p class="mb-0">Total Produk</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark text-center p-3">
                <h2>{{ $totalUsers }}</h2>
                <p class="mb-0">Total Users</p>
            </div>
        </div>
    </div>

    <h5 class="fw-bold">Order Terbaru</h5>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>User</th><th>Produk</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->product->name }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td><span class="badge bg-warning">{{ $order->status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
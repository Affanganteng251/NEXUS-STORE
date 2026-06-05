<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        abort_if(!Auth::check(), 401, 'Silakan login terlebih dahulu.');

        $request->validate([
            'game_id'        => 'required|string',
            'server_id'      => 'nullable|string',
            'payment_method' => 'required|string',
        ]);

        $order = Order::create([
            'user_id'        => Auth::id(),
            'product_id'     => $product->id,
            'game_id'        => $request->game_id,
            'server_id'      => $request->server_id,
            'total_price'    => $product->price,
            'status'         => 'pending',
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('orders.show', $order)
                         ->with('success', 'Order berhasil dibuat!');
    }

    public function show(Order $order)
    {
        abort_if(!Auth::check() || $order->user_id !== Auth::id(), 403, 'Akses ditolak.');
        
        return view('orders.show', compact('order'));
    }

    public function index(Request $request)
    {
        abort_if(!Auth::check(), 401, 'Silakan login terlebih dahulu.');

        /** @var \App\Models\User $user */
        $user = Auth::user(); 

        $orders = $user->orders()->with('product')
                       ->latest()
                       ->paginate(10);
                        
        return view('orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_if(!Auth::check() || $order->user_id !== Auth::id(), 403, 'Akses ditolak.');

        $request->validate([
            'status' => 'required|in:pending,paid,processing,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'status'  => $order->status
        ]);
    }

    public function destroy(Order $order)
    {
        abort_if(!Auth::check() || $order->user_id !== Auth::id(), 403, 'Akses ditolak.');

        if ($order->status === 'pending') {
            $order->delete();
            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }
}
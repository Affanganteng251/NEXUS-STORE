<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('game')) {
            $query->whereHas('product', fn($q) => $q->where('game', $request->game));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('game_id', 'like', "%$search%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%$search%"));
            });
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'      => Order::count(),
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed'  => Order::where('status', 'completed')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
            'revenue'    => Order::where('status', 'completed')->sum('total_price'),
        ];

        $games = \App\Models\Product::select('game')->distinct()->pluck('game');

        return view('admin.transactions.index', compact('transactions', 'stats', 'games'));
    }

    public function show(Order $transaction)
    {
        $transaction->load(['user', 'product.gameRelation']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Order $transaction)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processing,completed,cancelled'
        ]);

        $transaction->update(['status' => $request->status]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $transaction->status]);
        }

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Order $transaction)
    {
        $transaction->delete();
        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
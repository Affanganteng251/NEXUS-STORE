<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders   = Order::count();
        $totalProducts = Product::count();
        $totalUsers    = User::count();
        $totalRevenue  = Order::where('status', 'completed')->sum('total_price');
        $recentOrders  = Order::with(['user', 'product'])->latest()->take(8)->get();

        // Revenue 7 hari terakhir
        $revenues = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $revenueLabels = [];
        $revenueData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $revenueLabels[] = now()->subDays($i)->format('d M');
            $revenueData[]   = (int) ($revenues[$date] ?? 0);
        }

        // Bug fix: hapus ->with('product') yang tidak diperlukan pada query aggregasi dengan JOIN
        $gameStats = Order::selectRaw('products.game, COUNT(*) as total')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->groupBy('products.game')
            ->orderByDesc('total')
            ->get();

        $gameLabels = $gameStats->pluck('game')->toArray();
        $gameData   = $gameStats->pluck('total')->toArray();

        return view('admin.dashboard', compact(
            'totalOrders', 'totalProducts', 'totalUsers', 'totalRevenue',
            'recentOrders', 'revenueLabels', 'revenueData', 'gameLabels', 'gameData'
        ));
    }
}

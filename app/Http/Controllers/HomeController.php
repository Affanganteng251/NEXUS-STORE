<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Product::where('is_active', true);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('game', 'like', "%$search%");
            });
        }

        $products = $query->orderBy('game')->get()->groupBy('game');

        return view('home', compact('products', 'search'));
    }
}
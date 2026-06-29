<?php
namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $gamesQuery = Game::where('is_active', true)->with(['products' => function ($q) use ($search) {
            $q->where('is_active', true);
            if ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                });
            }
        }]);

        if ($search) {
            $gamesQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('developer', 'like', "%$search%")
                  ->orWhereHas('products', function ($q2) use ($search) {
                      $q2->where('is_active', true)->where('name', 'like', "%$search%");
                  });
            });
        }

        $games = $gamesQuery->get();

        return view('home', compact('games', 'search'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Product;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::withCount('products')->latest()->get();
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|unique:games,name',
            'developer'      => 'nullable|string',
            'image'          => 'nullable|string',
            'item_image'     => 'nullable|string',
            'color_gradient' => 'nullable|string',
            'has_server_id'  => 'boolean',
            'is_active'      => 'boolean',
        ]);

        Game::create([
            'name'           => $request->name,
            'developer'      => $request->developer,
            'image'          => $request->image,
            'item_image'     => $request->item_image,
            'color_gradient' => $request->color_gradient ?? 'linear-gradient(135deg,#1e2a3a,#16213e)',
            'has_server_id'  => $request->boolean('has_server_id'),
            'is_active'      => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'name'           => 'required|string|unique:games,name,' . $game->id,
            'developer'      => 'nullable|string',
            'image'          => 'nullable|string',
            'item_image'     => 'nullable|string',
            'color_gradient' => 'nullable|string',
            'has_server_id'  => 'boolean',
            'is_active'      => 'boolean',
        ]);

        $game->update([
            'name'           => $request->name,
            'developer'      => $request->developer,
            'image'          => $request->image,
            'item_image'     => $request->item_image,
            'color_gradient' => $request->color_gradient,
            'has_server_id'  => $request->boolean('has_server_id'),
            'is_active'      => $request->boolean('is_active'),
        ]);

        // Hapus produk yang dihapus admin
        if ($request->has('delete_products')) {
            Product::whereIn('id', $request->delete_products)
                ->where('game_id', $game->id)
                ->delete();
        }

        // Simpan perubahan produk
        if ($request->has('products')) {
            foreach ($request->products as $productData) {
                if ($productData['id'] === 'new') {
                    // Tambah produk baru
                    Product::create([
                        'name'          => $productData['name'],
                        'game'          => $game->name,
                        'game_id'       => $game->id,
                        'diamond_amount'=> $productData['diamond_amount'],
                        'price'         => $productData['price'],
                        'is_active'     => isset($productData['is_active']) ? 1 : 0,
                    ]);
                } else {
                    // Update produk lama
                    Product::where('id', $productData['id'])
                        ->where('game_id', $game->id)
                        ->update([
                            'name'          => $productData['name'],
                            'game'          => $game->name,
                            'diamond_amount'=> $productData['diamond_amount'],
                            'price'         => $productData['price'],
                            'is_active'     => isset($productData['is_active']) ? 1 : 0,
                        ]);
                }
            }
        }

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
    }
}
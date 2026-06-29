<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'game', 'game_id', 'diamond_amount', 'price', 'image', 'is_active'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function gameRelation()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
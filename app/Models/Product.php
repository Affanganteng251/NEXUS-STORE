<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'game', 'diamond_amount', 'price', 'image', 'is_active'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
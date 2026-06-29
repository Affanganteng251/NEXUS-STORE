<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'developer',
        'image',
        'item_image',
        'color_gradient',
        'has_server_id',
        'is_active',
    ];

    protected $casts = [
        'has_server_id' => 'boolean',
        'is_active'     => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
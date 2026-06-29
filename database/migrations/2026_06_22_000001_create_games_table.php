<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('developer')->nullable();
            $table->string('image')->nullable();        // gambar kartu game (home)
            $table->string('item_image')->nullable();   // gambar item/diamond (halaman order)
            $table->string('color_gradient')->nullable(); // warna kartu
            $table->boolean('has_server_id')->default(false); // apakah butuh Server ID
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
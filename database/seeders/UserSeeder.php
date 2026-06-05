<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::create([
            'name'     => 'Admin',
            'email'    => 'admin@tokodiamond.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        \App\Models\User::factory(5)->create();
    }
}
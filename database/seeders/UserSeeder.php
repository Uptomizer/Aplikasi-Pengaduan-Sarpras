<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'Administrator Sekolah',
        'email' => 'admin@skiks.com',
        'password' => bcrypt('password123'), // Jangan lupa di-hash
        'role' => 'admin',
    ]);
}
}

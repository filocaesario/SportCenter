<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Tambahkan ini untuk enkripsi password

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Admin Futsal',
            'email' => 'admin@sportcenter.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'admin',
        ]);

        // (Opsional) Membuat akun User biasa untuk testing
        User::create([
            'name' => 'User Pemain',
            'email' => 'user@sportcenter.com',
            'password' => Hash::make('user12345'),
            'role' => 'user',
        ]);
    }
}

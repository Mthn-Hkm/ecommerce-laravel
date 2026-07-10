<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin; // Tambahkan ini
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Menggunakan Factory untuk user dummy (opsional)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'point' => 10000,
        ]);

        // 2. Menambahkan Admin secara manual sesuai modul
        Admin::create([
            'name' => 'admin',
            'username' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@app.com',
            'password' => Hash::make('akuakuaku'),
            'role' => 'admin',
        ]);

        // 2. Akun Staff
        User::create([
            'name' => 'Petugas Peminjaman',
            'email' => 'staff@app.com',
            'password' => Hash::make('akuakuaku'),
            'role' => 'staff',
        ]);
    }
}

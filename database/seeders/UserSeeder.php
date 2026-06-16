<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Penting untuk enkripsi password
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Budi Santoso',
            'nim' => '12345678',           // Ini NIM untuk login
            'password' => Hash::make('123'), // Passwordnya 'password123'
        ]);
    }
}
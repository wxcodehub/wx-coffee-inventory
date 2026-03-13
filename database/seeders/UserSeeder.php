<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Memanggil model User
use Illuminate\Support\Facades\Hash; // Memanggil fungsi enkripsi password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin WX Coffee',
            'username' => 'admin',
            'password' => Hash::make('adminwx'), // Password wajib dienkripsi (Hash)
            'role' => 'admin',
        ]);
    }
}

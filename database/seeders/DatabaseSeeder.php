<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. HAPUS atau jadikan komentar kode bawaan Laravel ini:
        // \App\Models\User::factory(10)->create();
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // 2. Tambahkan pemanggilan UserSeeder khusus WX Coffee milik kita di sini:
        $this->call([
            UserSeeder::class,
        ]);
    }
}

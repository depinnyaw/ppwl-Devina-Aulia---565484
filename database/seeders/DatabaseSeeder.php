<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh portofolio selalu dibuat (lokal maupun server)
        $this->call(PortfolioSeeder::class);

        // Akun contoh HANYA untuk lokal/testing
        if (app()->environment(['local', 'testing'])) {
            User::firstOrCreate(
                ['email' => 'test@example.com'],
                ['name' => 'Test User', 'password' => Hash::make('password'), 'role' => 'user']
            );

            User::firstOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Admin', 'password' => Hash::make('password123'), 'role' => 'admin']
            );

            return;
        }

        // Di server: admin dibuat dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env
        $this->call(AdminUserSeeder::class);
    }
}
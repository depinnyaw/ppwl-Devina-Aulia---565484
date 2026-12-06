<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat satu akun admin untuk production.
 *
 * Isi dulu di .env server (jangan di-commit):
 *   ADMIN_NAME=Nama Kamu
 *   ADMIN_EMAIL=emailkamu@domain.com
 *   ADMIN_PASSWORD=password-yang-kuat
 *
 * Lalu jalankan: php artisan db:seed --class=AdminUserSeeder
 * Setelah berhasil, hapus ADMIN_PASSWORD dari .env.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->error('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di .env');

            return;
        }

        if (strlen($password) < 10) {
            $this->command?->error('ADMIN_PASSWORD minimal 10 karakter.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        $this->command?->info("Admin {$email} siap dipakai.");
    }
}

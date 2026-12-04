<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin email is overridable via ADMIN_EMAIL, defaults to admin@gudang.id.
        $email = env('ADMIN_EMAIL', 'admin@gudang.id');

        // Guard produksi: JANGAN pernah mereset password admin yang sudah dipakai
        // atau mencetak password plaintext ke console/log. Produksi wajib memasang
        // ADMIN_PASSWORD secara eksplisit lewat environment.
        if (app()->environment('production')) {
            if (empty(env('ADMIN_PASSWORD'))) {
                $this->command?->warn(
                    'UserSeeder dilewati di production: set ADMIN_PASSWORD untuk membuat/memperbarui admin.'
                );

                return;
            }

            User::withTrashed()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Admin Gudang',
                    'password' => Hash::make(env('ADMIN_PASSWORD')),
                    'role' => 'admin',
                    'deleted_at' => null,
                ]
            );

            return;
        }

        // Non-production (local/testing): selalu pastikan akun admin aktif dengan
        // password ADMIN_PASSWORD atau default 'admin123' setiap kali seeding.
        $password = env('ADMIN_PASSWORD') ?: 'admin123';

        User::withTrashed()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make($password),
                'role' => 'admin',
                'deleted_at' => null,
            ]
        );

        $this->command?->info("Admin siap: {$email} / {$password}");
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Admin Gudang',
                    'password' => Hash::make(env('ADMIN_PASSWORD')),
                    'role' => 'admin',
                ]
            );

            return;
        }

        // Non-production: buat akun bila belum ada. Akun yang SUDAH ADA tidak
        // ditimpa passwordnya supaya `db:seed` ulang tidak mereset kredensial.
        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = Str::random(16);

        User::create([
            'name' => 'Admin Gudang',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->command?->info("Admin dibuat: {$email} / {$password}");
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Always seed the real, usable admin account (idempotent, env-driven).
        $this->call(UserSeeder::class);

        // Only create the throwaway factory "Test User" outside production.
        // Guarded so the faker factory never runs in production environments.
        if (app()->environment('local', 'testing') && ! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}
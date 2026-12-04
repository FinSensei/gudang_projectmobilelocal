<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_menghasilkan_akun_admin_saja(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $admin = User::where('email', 'admin@gudang.id')->first();
        $pekerja = User::where('email', 'pekerja@gudang.id')->first();

        $this->assertNotNull($admin, 'Akun admin@gudang.id harus dibuat oleh seeder.');
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password), 'Password default admin di local/testing harus admin123.');
        $this->assertNull($pekerja, 'Akun pekerja tidak boleh dibuat karena aplikasi admin-only.');

        // Seeding ulang tetap idempoten & memulihkan password admin123
        $admin->update(['password' => Hash::make('lain12345')]);
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->assertTrue(Hash::check('admin123', $admin->fresh()->password));
    }
}
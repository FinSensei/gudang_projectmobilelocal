<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/** Smoke: semua halaman admin harus 200 (jaring regresi ringan). */
class SmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        auth()->logout();
        $this->actingAs(User::create([
            'name' => 'Smoke', 'email' => 'smoke@gudang.id',
            'password' => bcrypt('rahasia123'), 'role' => 'admin',
        ]));
    }

    public function test_semua_halaman_admin_ok(): void
    {
        foreach ([
            '/', '/barang', '/restock', '/opname', '/acara', '/proses',
            '/pengembalian', '/riwayat', '/kategori', '/log', '/qr', '/users', '/scan',
        ] as $u) {
            $this->get($u)->assertOk();
        }
    }
}
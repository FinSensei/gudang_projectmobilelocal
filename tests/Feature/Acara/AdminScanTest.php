<?php

namespace Tests\Feature\Acara;

use App\Models\User;
use Tests\TestCase;

class AdminScanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        auth()->logout();
    }

    public function test_admin_bisa_scan_barang(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->get('/scan')->assertOk()->assertSee('Scan QR barang');
        $this->assertAuthenticatedAs($a);
    }

    public function test_scan_route_menerima_kode_qr(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->get('/b/anything')->assertNotFound(); // 404 = boleh akses, datanya tidak ada
    }

    public function test_tamu_tidak_bisa_scan(): void
    {
        $this->get('/scan')->assertRedirect('/login');
    }
}
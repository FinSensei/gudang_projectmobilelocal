<?php

namespace Tests\Feature\Acara;

use App\Models\User;
use Tests\TestCase;

class ScanKameraTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        auth()->logout();
    }

    public function test_admin_bisa_buka_halaman_scan_kamera(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->get('/scan')->assertOk()->assertSee('Scan QR barang');
    }

    public function test_scan_kamera_punya_input_kode_manual(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->get('/scan')->assertOk()->assertSee('kode manual');
    }

    public function test_scan_kamera_butuh_login(): void
    {
        $this->get('/scan')->assertRedirect('/login');
    }
}
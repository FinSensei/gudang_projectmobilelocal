<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\TestCase;

class NavRoleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        auth()->logout();
    }

    public function test_nav_admin_memuat_link_beranda(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($admin);
        $this->get('/')->assertOk()->assertSee('Beranda', false)->assertSee('Pengguna', false);
    }

    public function test_nav_admin_memuat_bottom_tab_bar(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($admin);
        $this->get('/')->assertOk()->assertSee('class="tabbar"', false);
    }

    public function test_desktop_nav_sticky_punya_ikon_dan_penanda_aktif(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($admin);

        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('nav.nav-main{position:sticky', $home);
        $this->assertStringContainsString('class="desktop-nav nav-main"', $home);
        $this->assertStringContainsString('class="nav-ic"', $home);
        $this->assertStringContainsString('<a href="/" class="is-active">', $home);

        $riwayat = $this->get('/riwayat')->assertOk()->getContent();
        $this->assertStringContainsString('<a href="/riwayat" class="is-active">', $riwayat);
    }
}
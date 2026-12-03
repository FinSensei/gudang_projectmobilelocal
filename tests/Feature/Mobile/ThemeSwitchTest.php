<?php

namespace Tests\Feature\Mobile;

use Tests\TestCase;

class ThemeSwitchTest extends TestCase
{
    public function test_halaman_utama_memiliki_switch_tema_gelap_terang(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('id="theme-switch"', $html);
        $this->assertStringContainsString('role="switch"', $html);
        $this->assertStringContainsString(':root[data-theme="dark"]', $html);
        $this->assertStringContainsString("localStorage.getItem('gudang_theme')", $html);
    }

    public function test_halaman_login_memiliki_switch_tema_gelap_terang(): void
    {
        auth()->logout();
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('id="theme-switch"', $html);
        $this->assertStringContainsString('role="switch"', $html);
        $this->assertStringContainsString(':root[data-theme="dark"]', $html);
        $this->assertStringContainsString("localStorage.getItem('gudang_theme')", $html);
    }
}

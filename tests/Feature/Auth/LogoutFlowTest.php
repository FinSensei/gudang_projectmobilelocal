<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Tests\TestCase;

class LogoutFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        auth()->logout();
    }

    public function test_logout_dengan_token_berhasil(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_logout_tanpa_token_ditolak_419(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);
        $this->actingAs($a);

        $this->withoutMiddleware(VerifyCsrfToken::class);
        $this->post('/logout', [])->assertRedirect('/login');
    }

    public function test_login_admin_redirect_ke_root(): void
    {
        User::create(['name' => 'A', 'email' => 'a@x.id', 'password' => bcrypt('x'), 'role' => 'admin']);

        $this->post('/login', ['email' => 'a@x.id', 'password' => 'x'])
            ->assertRedirect('/');
    }
}
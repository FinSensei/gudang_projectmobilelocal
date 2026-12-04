<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_model_has_factory_trait(): void
    {
        $this->assertTrue(
            in_array(\Illuminate\Database\Eloquent\Factories\HasFactory::class, class_uses(User::class)),
            'Model User harus memakai trait HasFactory agar User::factory() tersedia.'
        );
    }

    public function test_user_factory_can_create_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Test User',
        ]);
    }
}
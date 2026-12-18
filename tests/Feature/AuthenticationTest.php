<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_creates_sanctum_token_and_logout_revokes_it(): void
    {
        $user = User::factory()->create(['password' => Hash::make('example123')]);
        $other = $user->createToken('other-device')->accessToken;

        $this->get('/login')->assertOk()->assertSee('name="_token"', false);
        $this->post('/login', ['email' => $user->email, 'password' => 'example123'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user, 'web');
        $tokenId = session('auth_token_id');
        $this->assertNotNull($tokenId);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenId, 'tokenable_id' => $user->id]);
        $this->get('/article/create')->assertForbidden();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest('web');
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $other->id]);
    }

    public function test_wrong_password_does_not_create_token(): void
    {
        $user = User::factory()->create(['password' => Hash::make('example123')]);
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_sanctum_api_requires_valid_bearer_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();

        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonPath('id', $user->id)
            ->assertJsonMissingPath('password');
    }
}

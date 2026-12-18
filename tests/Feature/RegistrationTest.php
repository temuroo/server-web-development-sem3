<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_signin_contains_form_and_csrf_field(): void
    {
        $this->get('/signin')->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_registration_stores_hashed_password_and_redirects(): void
    {
        $this->post('/signin', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'password' => 'example123',
        ])->assertRedirect('/login');

        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('example123', $user->password));
        $this->assertNotSame('example123', $user->password);
        $this->assertGuest();
    }

    public function test_invalid_form_redirects_with_errors(): void
    {
        $this->from('/signin')->post('/signin', [
            'name' => '',
            'email' => 'bad-email',
            'password' => '123',
        ])->assertRedirect('/signin')->assertSessionHasErrors(['name', 'email', 'password']);

        $this->get('/signin')->assertOk()->assertSee('Введите имя.');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_json_returns_422(): void
    {
        $this->postJson('/signin', [
            'name' => '',
            'email' => 'bad-email',
            'password' => '123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->post('/signin', [
            'name' => 'Другой',
            'email' => $user->email,
            'password' => 'example123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }
}

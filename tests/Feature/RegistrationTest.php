<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_signin_contains_form_and_csrf_field(): void
    {
        $this->get('/signin')->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_valid_data_returns_json_without_plain_password(): void
    {
        $this->post('/signin', [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'password' => 'example123',
        ])->assertOk()->assertExactJson([
            'name' => 'Тест',
            'email' => 'test@example.com',
            'password' => '********',
        ])->assertDontSee('example123');
    }

    public function test_invalid_form_redirects_with_errors(): void
    {
        $this->from('/signin')->post('/signin', [
            'name' => '',
            'email' => 'bad-email',
            'password' => '123',
        ])->assertRedirect('/signin')->assertSessionHasErrors(['name', 'email', 'password']);
        $this->get('/signin')->assertOk()->assertSee('Введите имя.');
    }

    public function test_invalid_json_returns_422(): void
    {
        $this->postJson('/signin', [
            'name' => '',
            'email' => 'bad-email',
            'password' => '123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password']);
    }
}

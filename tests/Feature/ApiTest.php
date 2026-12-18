<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_registration_login_logout(): void
    {
        $data = ['name' => 'Читатель', 'email' => 'api@example.com', 'password' => 'example123'];
        $this->postJson('/api/signin', $data + ['role_id' => 999])->assertCreated()
            ->assertJsonPath('user.email', $data['email'])->assertJsonMissingPath('user.password');
        $user = User::whereEmail($data['email'])->firstOrFail();
        $this->assertTrue($user->isReader());
        $this->assertTrue(Hash::check($data['password'], $user->password));
        $this->postJson('/api/signin', $data)->assertUnprocessable();
        $this->postJson('/api/login', ['email' => $data['email'], 'password' => 'bad'])->assertUnauthorized();
        $response = $this->postJson('/api/login', $data)->assertOk()->assertJsonStructure(['user', 'token']);
        $token = $response->json('token');
        $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonPath('id', $user->id);
        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_api_crud_permissions_validation_and_json(): void
    {
        $this->get('/api/article')->assertOk()->assertJsonStructure(['data', 'current_page']);
        $this->get('/api/article/9999')->assertNotFound()->assertJsonStructure(['message']);
        $this->post('/api/article', [])->assertUnauthorized()->assertJsonStructure(['message']);

        $reader = User::factory()->create();
        $moderator = User::factory()->moderator()->create();
        $data = Article::factory()->make()->getAttributes();
        $data['date'] = '2026-12-18';

        $this->withToken($reader->createToken('api')->plainTextToken)->postJson('/api/article', $data)->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->withToken($moderator->createToken('api')->plainTextToken)->postJson('/api/article', [])->assertUnprocessable();
        $id = $this->postJson('/api/article', $data)->assertCreated()->assertJsonPath('name', $data['name'])->json('id');
        $this->getJson("/api/article/{$id}")->assertOk()->assertJsonPath('id', $id)->assertJsonStructure(['comments']);
        $this->putJson("/api/article/{$id}", array_merge($data, ['name' => 'Изменено API']))->assertOk()->assertJsonPath('name', 'Изменено API');
        $this->deleteJson("/api/article/{$id}")->assertNoContent();
        $this->getJson("/api/article/{$id}")->assertNotFound();
    }
}

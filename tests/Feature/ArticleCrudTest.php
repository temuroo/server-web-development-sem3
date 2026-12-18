<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    private function data(): array
    {
        return [
            'name' => 'Проверочная статья',
            'date' => '2026-12-18',
            'preview_image' => 'preview.webp',
            'full_image' => 'full.webp',
            'shortDesc' => 'Краткое описание',
            'desc' => 'Полный текст новости',
        ];
    }

    public function test_seeder_populates_articles_without_duplicates(): void
    {
        $this->seed();
        $this->assertDatabaseCount('articles', 18);
        $this->assertDatabaseHas('articles', ['name' => 'What is Lorem Ipsum?']);
        $this->seed();
        $this->assertDatabaseCount('articles', 18);
    }

    public function test_database_articles_are_paginated(): void
    {
        Article::factory()->count(12)->create();
        $this->get('/')->assertOk()->assertViewHas('articles', fn ($articles) =>
            $articles->total() === 12 && $articles->count() === 5 && $articles->currentPage() === 1
        );
        $this->get('/?page=3')->assertOk()->assertViewHas('articles', fn ($articles) =>
            $articles->count() === 2 && $articles->currentPage() === 3
        );
    }

    public function test_guest_reads_articles_but_cannot_manage_them(): void
    {
        $article = Article::factory()->create();
        $this->get(route('articles.show', $article))->assertOk()->assertSee($article->name);
        $this->get(route('articles.create'))->assertRedirect('/login');
        $this->post(route('articles.store'), $this->data())->assertRedirect('/login');
        $this->get(route('articles.edit', $article))->assertRedirect('/login');
        $this->put(route('articles.update', $article), $this->data())->assertRedirect('/login');
        $this->delete(route('articles.destroy', $article))->assertRedirect('/login');
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_moderator_creates_reads_updates_and_deletes_article(): void
    {
        $this->actingAs(User::factory()->moderator()->create(), 'web');

        $this->get(route('articles.create'))->assertOk()->assertSee('name="_token"', false);
        $this->post(route('articles.store'), $this->data())->assertRedirect();
        $article = Article::firstOrFail();
        $this->assertDatabaseHas('articles', ['name' => 'Проверочная статья']);
        $this->get(route('articles.show', $article))->assertOk()->assertSee('Полный текст новости');
        $this->get(route('articles.edit', $article))->assertOk()->assertSee('Проверочная статья');

        $this->put(route('articles.update', $article), array_merge($this->data(), ['name' => 'Изменено']))
            ->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'name' => 'Изменено']);

        $this->delete(route('articles.destroy', $article))->assertRedirect('/');
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->get(route('articles.show', $article))->assertNotFound();
    }

    public function test_create_and_update_validate_input(): void
    {
        $this->actingAs(User::factory()->moderator()->create(), 'web');
        $article = Article::factory()->create();
        $invalid = array_merge($this->data(), ['name' => '', 'preview_image' => '../.env', 'date' => 'bad']);
        $this->postJson(route('articles.store'), $invalid)
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'date', 'preview_image']);
        $this->putJson(route('articles.update', $article), $invalid)
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'date', 'preview_image']);
        $this->assertDatabaseCount('articles', 1);
        $this->assertSame($article->name, $article->fresh()->name);
    }
}

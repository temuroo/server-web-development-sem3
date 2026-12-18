<?php

namespace Tests\Feature;

use App\Mail\DailyStatisticsMail;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CacheStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cache_is_saved_and_invalidated_for_articles_and_comments(): void
    {
        $moderator = User::factory()->moderator()->create();
        $article = Article::factory()->create();
        Article::factory()->count(5)->create();
        $this->get('/')->assertOk();
        $this->get('/?page=2')->assertOk();
        $this->assertTrue(Cache::has('articles.page.1'));
        $this->assertTrue(Cache::has('articles.page.2'));
        $this->assertDatabaseHas('cache', ['key' => config('cache.prefix').'articles.page.1']);

        $data = Article::factory()->make()->getAttributes();
        $data['date'] = '2026-12-18';
        $this->actingAs($moderator)->post('/article', $data)->assertRedirect();
        $this->assertFalse(Cache::has('articles.page.1'));
        $this->assertFalse(Cache::has('articles.page.2'));
        $this->get('/')->assertSee($data['name']);

        $this->get("/article/{$article->id}")->assertOk();
        $this->assertTrue(Cache::has("article.{$article->id}"));
        $comment = $article->comments()->create(['user_id' => $moderator->id, 'text' => 'Проверка кеша']);
        $this->get("/article/{$article->id}")->assertDontSee('Проверка кеша');
        $this->patch("/comments/{$comment->id}")->assertRedirect();
        $this->assertFalse(Cache::has("article.{$article->id}"));
        $this->get("/article/{$article->id}")->assertSee('Проверка кеша');
        $this->delete("/comments/{$comment->id}")->assertRedirect();
        $this->get("/article/{$article->id}")->assertDontSee('Проверка кеша');

        $this->put("/article/{$article->id}", array_merge($data, ['name' => 'Обновлённая новость']))->assertRedirect();
        $this->assertFalse(Cache::has("article.{$article->id}"));
        $this->assertFalse(Cache::has('articles.page.1'));
        $this->get("/article/{$article->id}")->assertSee('Обновлённая новость');
        $this->delete("/article/{$article->id}")->assertRedirect();
        $this->assertFalse(Cache::has("article.{$article->id}"));
    }

    public function test_statistics_counts_only_today_and_sends_to_moderators(): void
    {
        Mail::fake();
        $moderator = User::factory()->moderator()->create();
        $reader = User::factory()->create();
        $article = Article::factory()->create();
        $this->get("/article/{$article->id}")->assertOk();
        $this->getJson("/api/article/{$article->id}")->assertOk();
        $this->get('/article/99999')->assertNotFound();
        $this->assertDatabaseCount('article_views', 2);
        ArticleView::create(['url' => '/article/1', 'created_at' => now()->subDay()])->forceFill(['created_at' => now()->subDay()])->save();
        $article->comments()->create(['user_id' => $reader->id, 'text' => 'Сегодня']);
        $article->comments()->create(['user_id' => $reader->id, 'text' => 'Вчера'])->forceFill(['created_at' => now()->subDay()])->save();

        $this->artisan('statistics:send')->expectsOutput('Просмотры: 2; комментарии: 1')->assertExitCode(0);
        Mail::assertSent(DailyStatisticsMail::class, fn ($mail) => $mail->hasTo($moderator->email) && $mail->views === 2 && $mail->comments === 1);
        Mail::assertNotSent(DailyStatisticsMail::class, fn ($mail) => $mail->hasTo($reader->email));
    }
}

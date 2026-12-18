<?php

namespace Tests\Feature;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_cannot_manage_articles_or_comments(): void
    {
        $reader = User::factory()->create();
        $article = Article::factory()->create();
        $comment = $article->comments()->create(['user_id' => $reader->id, 'text' => 'Тест']);

        $this->actingAs($reader)->get('/')->assertOk()->assertDontSee('Создать новость');
        $this->get('/article/create')->assertForbidden();
        $this->postJson('/article', [])->assertForbidden()->assertJsonPath('message', 'Создавать новости может только модератор.');
        $this->get("/article/{$article->id}/edit")->assertForbidden();
        $this->putJson("/article/{$article->id}", [])->assertForbidden();
        $this->deleteJson("/article/{$article->id}")->assertForbidden();
        $this->get('/comments/moderation')->assertForbidden();
        $this->patchJson("/comments/{$comment->id}")->assertForbidden();
        $this->deleteJson("/comments/{$comment->id}")->assertForbidden();
    }

    public function test_comment_is_hidden_until_approved_and_can_be_rejected(): void
    {
        $article = Article::factory()->create();
        $reader = User::factory()->create();
        $moderator = User::factory()->moderator()->create();

        $this->post("/article/{$article->id}/comments", ['text' => 'Комментарий'])->assertRedirect('/login');
        $this->actingAs($reader)->post("/article/{$article->id}/comments", [
            'text' => 'Ожидает проверки', 'approved' => true,
        ])->assertRedirect()->assertSessionHas('success', 'Комментарий ожидает модерации.');
        $comment = Comment::firstOrFail();
        $this->assertFalse($comment->approved);
        $this->get("/article/{$article->id}")->assertOk()->assertDontSee('Ожидает проверки');

        $this->actingAs($moderator)->get('/comments/moderation')->assertOk()->assertSee('Ожидает проверки');
        $this->patch("/comments/{$comment->id}")->assertRedirect();
        $this->assertTrue($comment->fresh()->approved);
        $this->get('/comments/moderation')->assertOk()->assertDontSee('Ожидает проверки');
        $this->get("/article/{$article->id}")->assertOk()->assertSee('Ожидает проверки');

        $rejected = $article->comments()->create(['user_id' => $reader->id, 'text' => 'Отклонить']);
        $this->delete("/comments/{$rejected->id}")->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $rejected->id]);
    }

    public function test_new_article_sends_mail_to_moderators(): void
    {
        Mail::fake();
        $moderator = User::factory()->moderator()->create();
        $reader = User::factory()->create();
        $data = Article::factory()->make()->getAttributes();
        $data['date'] = '2026-12-18';

        $this->actingAs($moderator)->post('/article', $data)->assertRedirect();
        $article = Article::firstOrFail();
        Mail::assertSent(NewArticleMail::class, fn ($mail) => $mail->hasTo($moderator->email) && $mail->article->id === $article->id);
        Mail::assertNotSent(NewArticleMail::class, fn ($mail) => $mail->hasTo($reader->email));
        $this->assertStringContainsString($article->name, (new NewArticleMail($article))->render());
    }
}

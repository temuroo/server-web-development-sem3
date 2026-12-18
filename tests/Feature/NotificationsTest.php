<?php

namespace Tests\Feature;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Broadcasting\BroadcastEvent;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_article_queues_mail_and_broadcast_and_notifies_readers(): void
    {
        Queue::fake();
        $moderator = User::factory()->moderator()->create();
        $reader = User::factory()->create();
        $other = User::factory()->create();
        $data = Article::factory()->make()->getAttributes();
        $data['date'] = '2026-12-18';

        $this->actingAs($moderator)->post('/article', $data)->assertRedirect();
        $article = Article::firstOrFail();
        Queue::assertPushed(VeryLongJob::class, fn ($job) => $job->article->id === $article->id);
        Queue::assertPushed(BroadcastEvent::class, fn ($job) => $job->event instanceof NewArticleEvent);
        $event = new NewArticleEvent($article);
        $this->assertInstanceOf(ShouldBroadcast::class, $event);
        $this->assertSame('test', $event->broadcastOn()->name);
        $this->assertSame(['article' => ['id' => $article->id, 'name' => $article->name]], $event->broadcastWith());
        $notification = $reader->unreadNotifications()->firstOrFail();
        $this->assertSame($article->id, $notification->data['article_id']);
        $this->assertSame(1, $other->unreadNotifications()->count());
        $this->assertSame(0, $moderator->unreadNotifications()->count());

        $this->actingAs($other)->get(route('notifications.show', $notification->id))->assertNotFound();
        $this->actingAs($reader)->get('/')->assertSee('Уведомления (1)')->assertSee($article->name);
        $this->get(route('notifications.show', $notification->id))->assertRedirect(route('articles.show', $article));
        $this->assertNotNull($notification->fresh()->read_at);
        $this->get('/')->assertSee('Уведомления (0)');
    }

    public function test_database_queue_worker_sends_mail(): void
    {
        config(['queue.default' => 'database']);
        Mail::fake();
        $moderator = User::factory()->moderator()->create();
        $article = Article::factory()->create();

        VeryLongJob::dispatch($article);
        $this->assertDatabaseCount('jobs', 1);
        Mail::assertNothingSent();
        $this->artisan('queue:work', ['--once' => true, '--tries' => 1])->assertExitCode(0);
        $this->assertDatabaseCount('jobs', 0);
        Mail::assertSent(NewArticleMail::class, fn ($mail) => $mail->hasTo($moderator->email));
    }
}

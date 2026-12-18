<?php

namespace App\Console\Commands;

use App\Mail\DailyStatisticsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'statistics:send';
    protected $description = 'Отправить модераторам статистику за текущий день';

    public function handle(): int
    {
        $views = ArticleView::whereDate('created_at', today())->count();
        $comments = Comment::whereDate('created_at', today())->count();

        foreach (User::moderators()->get() as $moderator) {
            Mail::to($moderator->email)->send(new DailyStatisticsMail($views, $comments));
        }

        $this->info("Просмотры: {$views}; комментарии: {$comments}");

        return self::SUCCESS;
    }
}

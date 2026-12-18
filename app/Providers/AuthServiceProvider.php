<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Article::class => ArticlePolicy::class,
    ];

    public function boot(): void
    {
        // Модератор проходит проверку до остальных шлюзов и политик.
        Gate::before(fn (User $user) => $user->isModerator() ? true : null);

        Gate::define('moderate-comments', fn (User $user) =>
            Response::deny('Модерация доступна только модератору.'));
    }
}

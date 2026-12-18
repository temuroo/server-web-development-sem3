<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Jobs\VeryLongJob;
use App\Events\NewArticleEvent;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    // Список новостей из базы данных, по 5 на странице.
    public function index()
    {
        $articles = $this->cachedArticles();

        return view('home', compact('articles'));
    }

    public function create()
    {
        $this->authorize('create', Article::class);
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);
        $article = $this->createArticle($request);

        return redirect()->route('articles.show', $article)->with('success', 'Статья создана.');
    }

    public function show(Article $article)
    {
        $article = $this->cachedArticle($article);

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);
        $this->updateArticle($request, $article);

        return redirect()->route('articles.show', $article)->with('success', 'Статья обновлена.');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $this->deleteArticle($article);

        return redirect()->route('home')->with('success', 'Статья удалена.');
    }

    protected function cachedArticles(): LengthAwarePaginator
    {
        $page = max(1, (int) request('page', 1));
        $total = Cache::remember('articles.total', 600, fn () => Article::count());
        $items = $page <= max(1, (int) ceil($total / 5))
            ? Cache::remember("articles.page.{$page}", 600, fn () =>
                Article::orderByDesc('id')->forPage($page, 5)->get())
            : collect();

        return new LengthAwarePaginator($items, $total, 5, $page, ['path' => request()->url()]);
    }

    protected function cachedArticle(Article $article): Article
    {
        return Cache::rememberForever("article.{$article->id}", fn () =>
            $article->load('approvedComments.user'));
    }

    protected function createArticle(Request $request): Article
    {
        $article = Article::create($this->validateArticle($request));

        Cache::forget('articles.total');
        $pages = max(1, (int) ceil(Article::count() / 5));
        for ($page = 1; $page <= $pages; $page++) {
            Cache::forget("articles.page.{$page}");
        }

        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);
        Notification::send(
            User::readers()->whereKeyNot($request->user()->id)->get(),
            new NewArticleNotification($article)
        );

        return $article;
    }

    protected function updateArticle(Request $request, Article $article): void
    {
        $article->update($this->validateArticle($request));
        Cache::flush();
    }

    protected function deleteArticle(Article $article): void
    {
        $article->delete();
        Cache::flush();
    }

    protected function validateArticle(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'preview_image' => ['required', 'in:preview.webp,preview_2.webp'],
            'full_image' => ['required', 'in:full.webp,full_2.jpeg'],
            'shortDesc' => ['required', 'string', 'max:500'],
            'desc' => ['required', 'string', 'max:20000'],
        ], [
            'required' => 'Заполните поле.',
            'date_format' => 'Укажите дату в правильном формате.',
            'in' => 'Выберите изображение из списка.',
            'max' => 'Превышена допустимая длина.',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Список новостей из базы данных, по 5 на странице.
    public function index()
    {
        $articles = Article::orderByDesc('id')->paginate(5);

        return view('home', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $article = Article::create($this->validateArticle($request));

        return redirect()->route('articles.show', $article)->with('success', 'Статья создана.');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $article->update($this->validateArticle($request));

        return redirect()->route('articles.show', $article)->with('success', 'Статья обновлена.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('home')->with('success', 'Статья удалена.');
    }

    private function validateArticle(Request $request): array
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

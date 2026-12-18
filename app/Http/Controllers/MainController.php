<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    // Получаем список статей из JSON-файла.
    private function articles(): array
    {
        return json_decode(file_get_contents(public_path('articles.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public function index()
    {
        return view('json-news', ['articles' => $this->articles()]);
    }

    public function galery(int $id)
    {
        // Нумерация статей начинается с 1.
        $article = $this->articles()[$id - 1] ?? null;
        abort_if($article === null, 404);

        return view('galery', ['article' => $article]);
    }
}

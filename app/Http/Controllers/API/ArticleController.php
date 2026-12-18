<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\ArticleController as WebArticleController;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends WebArticleController
{
    public function index()
    {
        return response()->json($this->cachedArticles());
    }

    public function show(Article $article)
    {
        $article = $this->cachedArticle($article);
        $data = $article->attributesToArray();
        $data['comments'] = $article->approvedComments->map(fn ($comment) => [
            'id' => $comment->id,
            'text' => $comment->text,
            'author' => $comment->user->name,
            'created_at' => $comment->created_at,
        ]);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        return response()->json($this->createArticle($request), 201);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);
        $this->updateArticle($request, $article);

        return response()->json($article);
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $this->deleteArticle($article);

        return response()->noContent();
    }
}

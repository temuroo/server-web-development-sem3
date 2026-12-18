<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $data = $request->validate(['text' => ['required', 'string', 'max:2000']]);
        $article->comments()->create([
            'user_id' => $request->user()->id,
            'text' => $data['text'],
        ]);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Комментарий ожидает модерации.');
    }

    public function index()
    {
        $this->authorize('moderate-comments');
        $comments = Comment::where('approved', false)->with('article', 'user')->latest()->get();

        return view('comments.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $this->authorize('moderate-comments');
        $comment->update(['approved' => true]);
        Cache::forget("article.{$comment->article_id}");

        return redirect()->route('comments.index')->with('success', 'Комментарий принят.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('moderate-comments');
        $comment->delete();
        Cache::forget("article.{$comment->article_id}");

        return redirect()->route('comments.index')->with('success', 'Комментарий отклонён.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function show(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $article = Article::find($notification->data['article_id']);
        if (!$article) {
            return redirect()->route('home')->with('success', 'Статья удалена.');
        }

        return redirect()->route('articles.show', $article);
    }
}

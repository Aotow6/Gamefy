<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate(['body' => 'required|string|max:1000']);

        $article->comments()->create([
            'user_id' => Auth::id(),
            'body'    => $request->body,
        ]);

        return back();
    }

   public function destroy(Comment $comment)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (Auth::id() !== $comment->user_id && !$user->isAdmin()) {
        abort(403);
    }
    $comment->delete();
    return back();
}
}
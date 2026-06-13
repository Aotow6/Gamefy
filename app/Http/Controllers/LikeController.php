<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;
class LikeController extends Controller
{
   public function toggle(Article $article)
{
    $like = $article->likes()->where('user_id', Auth::id());

    if ($like->exists()) {
        $like->delete();
    } else {
        $article->likes()->create(['user_id' => Auth::id()]);
    }

    return back();
}
}
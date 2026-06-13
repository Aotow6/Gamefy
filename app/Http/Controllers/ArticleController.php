<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
{
    $query = Article::with([
        'user:id,name',
        'category:id,name,slug,color',
        'game:id,name,slug,genre,cover_image',
        'tags:id,name,slug',
    ])
    ->withCount('comments')
    ->published()
    ->latest('published_at');

    if ($request->filled('q')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', "%{$request->q}%")
              ->orWhere('excerpt', 'like', "%{$request->q}%")
              ->orWhere('content', 'like', "%{$request->q}%");
        });
    }

    if ($request->filled('category')) {
        $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
    }

    if ($request->filled('tag')) {
        $query->whereHas('tags', fn($q) => $q->where('slug', $request->tag));
    }

    return Inertia::render('Home', [
        'articles'   => $query->paginate(9)->withQueryString(),
        'categories' => Category::select('id','name','slug','color')->get(),
        'tags'       => Tag::select('id','name','slug')->get(),
        'filters'    => $request->only(['q', 'category', 'tag']),
    ]);
}

public function show(string $slug)
{
    $article = Article::with([
        'user:id,name,avatar,role',
        'category:id,name,slug,color,icon',
        'game:id,name,slug,cover_image,genre,developer,publisher',
        'tags:id,name,slug',
        'comments.user:id,name,avatar',   // ← hanya id,name,avatar
        'likes:id,article_id,user_id',
    ])
    ->where('slug', $slug)
    ->published()
    ->firstOrFail();

    $related = Article::with(['user:id,name', 'category:id,name,slug,color', 'game:id,name,genre'])
        ->select('id','user_id','category_id','game_id','title','slug','thumbnail','excerpt','published_at')
        ->published()
        ->where('id', '!=', $article->id)
        ->when($article->game_id, function($query) use ($article) {
            $query->whereHas('game', function($q) use ($article) {
                $q->where('id', $article->game_id)
                  ->orWhere('genre', $article->game->genre);
            })
            ->orderByRaw('game_id = ? DESC', [$article->game_id]);
        })
        ->latest('published_at')
        ->limit(4)
        ->get();

    $latest = Article::with(['user:id,name', 'category:id,name,slug,color', 'game:id,name'])
        ->select('id','user_id','category_id','game_id','title','slug','thumbnail','published_at')
        ->published()
        ->where('id', '!=', $article->id)
        ->latest('published_at')
        ->limit(5)
        ->get();

    $sameCategory = Article::with(['user:id,name', 'category:id,name,slug,color'])
        ->select('id','user_id','category_id','title','slug','thumbnail','published_at')
        ->published()
        ->where('category_id', $article->category_id)
        ->where('id', '!=', $article->id)
        ->latest('published_at')
        ->limit(4)
        ->get();

        /** @var \App\Models\User|null $user */
    $user = Auth::user();

    return Inertia::render('Article/Show', [
        'article'      => $article,
        'likedByMe'    => $article->isLikedBy($user),
        'related'      => $related,
        'latest'       => $latest,
        'sameCategory' => $sameCategory,
    ]);
}
}
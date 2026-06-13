<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Comment;
use App\Models\Like;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'articles'  => Article::count(),
                'published' => Article::where('is_published', true)->count(),
                'drafts'    => Article::where('is_published', false)->count(),
                'users'     => User::where('role', 'user')->count(),
                'comments'  => Comment::count(),
                'likes'     => Like::count(),
            ],
            'recent' => Article::with(['user:id,name', 'category:id,name,color'])
                ->select('id','user_id','category_id','title','slug','is_published','published_at','created_at')
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
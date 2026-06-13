<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Game;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['user', 'category', 'game'])->latest();

        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        return Inertia::render('Admin/Articles/Index', [
            'articles' => $query->paginate(10)->withQueryString(),
            'filters'  => $request->only('q'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Articles/Form', [
            'categories' => Category::all(),
            'games'      => Game::orderBy('name')->get(),
            'tags'       => Tag::all(),
            'article'    => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'content'     => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'game_id'     => 'nullable|exists:games,id',
            'thumbnail'   => 'nullable|image|max:2048',
            'is_published'=> 'boolean',
            'tags'        => 'array',
            'tags.*'      => 'exists:tags,id',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('articles', 'public');
        }

        $data['user_id'] = Auth::id();

        $data['published_at'] = $data['is_published'] ? now() : null;

        $article = Article::create($data);
        $this->deleteUnusedSessionUploads($data['content']);
            session()->forget('tiptap_uploads');
        session()->forget('tiptap_uploads');
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        return Inertia::render('Admin/Articles/Form', [
            'categories' => Category::all(),
            'games'      => Game::orderBy('name')->get(),
            'tags'       => Tag::all(),
            'article'    => $article->load('tags'),
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'content'     => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'game_id'     => 'nullable|exists:games,id',
            'thumbnail'   => 'nullable|image|max:2048',
            'is_published'=> 'boolean',
            'tags'        => 'array',
            'tags.*'      => 'exists:tags,id',
        ]);

        if ($request->hasFile('thumbnail')) {
    if ($article->thumbnail) Storage::disk('public')->delete($article->thumbnail);
    $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
} else {
    unset($data['thumbnail']);
}

        if ($data['is_published'] && !$article->published_at) {
    $data['published_at'] = now();
} elseif (!$data['is_published']) {
    $data['published_at'] = null;
}

        $this->deleteOrphanedImages($article->content, $data['content']);
        $this->deleteUnusedSessionUploads($data['content']);
        $article->update($data);
        session()->forget('tiptap_uploads');
        $article->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diupdate.');
    }

    public function destroy(Article $article)
    {
        if ($article->thumbnail) Storage::disk('public')->delete($article->thumbnail);
        $this->deleteOrphanedImages($article->content, '');
        $article->delete();
        return back()->with('success', 'Artikel dihapus.');
    }

    // Endpoint untuk upload gambar inline dari TipTap editor
    public function uploadImage(Request $request)
{
    $request->validate(['image' => 'required|image|max:3072']);
    $path = $request->file('image')->store('articles/content', 'public');
    
    // Track uploaded images in session
    $uploaded = session()->get('tiptap_uploads', []);
    $uploaded[] = $path;
    session()->put('tiptap_uploads', $uploaded);
    
    return response()->json(['url' => Storage::url($path)]);
}

    private function extractImagePaths(string $content): array
{
    preg_match_all('/<img[^>]+src="\/storage\/([^"]+)"/', $content, $matches);
    return $matches[1] ?? [];
}

private function deleteOrphanedImages(string $oldContent, string $newContent): void
{
    $oldImages = $this->extractImagePaths($oldContent);
    $newImages = $this->extractImagePaths($newContent);
    
    foreach (array_diff($oldImages, $newImages) as $path) {
        Storage::disk('public')->delete($path);
    }
}
public function discardUploads()
{
    $uploads = session()->pull('tiptap_uploads', []);
    foreach ($uploads as $path) {
        Storage::disk('public')->delete($path);
    }
    return response()->json(['ok' => true]);
}
private function deleteUnusedSessionUploads(string $finalContent): void
{
    $uploads = session()->get('tiptap_uploads', []);
    foreach ($uploads as $path) {
        if (!str_contains($finalContent, $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
}
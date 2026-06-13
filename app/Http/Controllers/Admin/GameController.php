<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class GameController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Games/Index', [
            'games' => Game::withCount('articles')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
    'name' => 'required|string|max:255',
    'genre' => 'nullable|string|max:255',
    'developer' => 'nullable|string|max:255',
    'publisher' => 'nullable|string|max:255',
    'cover_image' => 'nullable|image|max:2048',
]);

if ($request->hasFile('cover_image')) {
    $data['cover_image'] = $request->file('cover_image')->store('games', 'public');
}
        $data['slug'] = Str::slug($data['name']);
        Game::create($data);
        return back()->with('success', 'Game ditambahkan.');
    }

    public function update(Request $request, Game $game)
{
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'genre'       => 'nullable|string|max:255',
        'developer'   => 'nullable|string|max:255',
        'publisher'   => 'nullable|string|max:255',
        'cover_image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('cover_image')) {
        if ($game->cover_image) {
            \Storage::disk('public')->delete($game->cover_image);
        }
        $data['cover_image'] = $request->file('cover_image')->store('games', 'public');
    } else {
        unset($data['cover_image']); // jangan overwrite dengan null
    }

    $data['slug'] = Str::slug($data['name']);
    $game->update($data);

    return back()->with('success', 'Game diupdate.');
}

    public function destroy(Game $game)
    {
        $game->delete();
        return back()->with('success', 'Game dihapus.');
    }
}
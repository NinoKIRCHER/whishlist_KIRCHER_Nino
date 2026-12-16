<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::query()
            ->with('category')
            ->when($request->query('category'), fn($query, $id) =>
            $query->where('category_id', $id))
            ->when($request->query('search'), fn($query, $search) =>
            $query->where('title', 'like', "%{$search}%"))
            ->paginate(9)
            ->withQueryString();

        $featured = Game::with(['category', 'platforms'])
            ->where('featured', true)
            ->first();

        $topRated = Game::with('category')
            ->orderByDesc('rating')
            ->limit(6)
            ->get();

        $wishlistIds = $request->user()?->wishlist()->pluck('games.id')->all() ?? [];

        return view('home', [
            'games' => $games,
            'categories' => Category::withCount('games')->get(),
            'featured' => $featured,
            'topRated' => $topRated,
            'wishlistIds' => $wishlistIds,
        ]);
    }

    public function show(int $id)
    {
        return view('game-detail', [
            'gameDetails' => Game::with(['category', 'platforms'])->findOrFail($id),
        ]);
    }

    public function create()
    {
        return view('games.create', [
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function store(StoreGameRequest $request)
    {
        $validated = $request->validated();

        $game = Game::create(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Jeu créé !');
    }

    public function edit(Game $game)
    {
        return view('games.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game)
    {
        $validated = $request->validated();

        $game->update(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Jeu mis à jour !');
    }

    public function destroy(Game $game)
    {
        $game->platforms()->detach();
        $game->delete();

        return redirect()->route('home')->with('success', 'Jeu supprimé !');
    }
}

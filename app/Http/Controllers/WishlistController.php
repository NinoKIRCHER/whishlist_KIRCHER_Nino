<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $games = $request->user()
            ->wishlist()
            ->with(['category', 'platforms'])
            ->get();

        return view('wishlist', ['games' => $games]);
    }

    public function store(Request $request, Game $game)
    {
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }

    public function destroy(Request $request, Game $game)
    {
        $request->user()->wishlist()->detach($game->id);

        return back()->with('success', 'Jeu retiré de votre wishlist.');
    }
}

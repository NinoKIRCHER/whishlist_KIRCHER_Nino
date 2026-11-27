<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        return view('home', [
            'gamesList' => Game::all(),
        ]);
    }

    public function show(int $id)
    {
        return view('game-detail', [
            'gameDetails' => Game::findOrFail($id),
        ]);
    }
}

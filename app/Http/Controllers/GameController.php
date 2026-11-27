<?php

namespace App\Http\Controllers;

class GameController extends Controller
{
    private array $gamesCatalog = [
        1 => [
            'title' => 'Elden Ring',
            'synopsis' => 'Un vaste monde ouvert de dark fantasy rempli de mystères et de boss légendaires.',
            'release_year' => 2022,
            'rating' => 9.5,
            'category' => 'Action-RPG',
            'platforms' => ['PC', 'PS5', 'Xbox Series'],
            'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
        ],
        2 => [
            'title' => 'Cyberpunk 2077',
            'synopsis' => 'Une aventure cyberpunk immersive dans la mégalopole futuriste de Night City.',
            'release_year' => 2020,
            'rating' => 8.8,
            'category' => 'RPG / FPS',
            'platforms' => ['PC', 'PS5', 'Xbox Series'],
            'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
        ],
        3 => [
            'title' => 'Hollow Knight',
            'synopsis' => 'Une exploration souterraine exigeante dans les ruines d\'un royaume d\'insectes.',
            'release_year' => 2017,
            'rating' => 9.4,
            'category' => 'Metroidvania',
            'platforms' => ['PC', 'Switch', 'PS4'],
            'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
        ],
        4 => [
            'title' => 'The Witcher 3: Wild Hunt',
            'synopsis' => 'Une traque épique à travers un monde dévasté par la guerre et les monstres.',
            'release_year' => 2015,
            'rating' => 9.8,
            'category' => 'Action-RPG',
            'platforms' => ['PC', 'PS5', 'Xbox Series', 'Switch'],
            'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
        ],
    ];

    public function index()
    {
        return view('home', [
            'gamesList' => $this->gamesCatalog,
        ]);
    }

    public function show(int $id)
    {
        abort_unless(isset($this->gamesCatalog[$id]), 404);

        return view('game-detail', [
            'gameIdentifier' => $id,
            'gameDetails' => $this->gamesCatalog[$id],
        ]);
    }
}

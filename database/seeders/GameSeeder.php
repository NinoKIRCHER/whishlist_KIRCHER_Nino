<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $platforms = Platform::pluck('id', 'name');

        $games = [
            [
                'title' => 'Elden Ring',
                'synopsis' => 'Un vaste monde ouvert de dark fantasy rempli de mystères et de boss légendaires.',
                'release_year' => 2022,
                'rating' => 9.5,
                'playtime_hours' => 120,
                'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
                'featured' => true,
                'status' => 'completed',
                'category' => 'Action-RPG',
                'platforms' => ['PC', 'PS5', 'Xbox Series'],
            ],
            [
                'title' => 'Cyberpunk 2077',
                'synopsis' => 'Une aventure cyberpunk immersive dans la mégalopole futuriste de Night City.',
                'release_year' => 2020,
                'rating' => 8.8,
                'playtime_hours' => 85,
                'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
                'featured' => true,
                'status' => 'playing',
                'category' => 'RPG / FPS',
                'platforms' => ['PC', 'PS5', 'Xbox Series'],
            ],
            [
                'title' => 'Hollow Knight',
                'synopsis' => 'Une exploration souterraine exigeante dans les ruines d\'un royaume d\'insectes.',
                'release_year' => 2017,
                'rating' => 9.4,
                'playtime_hours' => 45,
                'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'completed',
                'category' => 'Metroidvania',
                'platforms' => ['PC', 'Switch', 'PS4'],
            ],
            [
                'title' => 'The Witcher 3: Wild Hunt',
                'synopsis' => 'Une traque épique à travers un monde dévasté par la guerre et les monstres.',
                'release_year' => 2015,
                'rating' => 9.8,
                'playtime_hours' => 150,
                'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
                'featured' => true,
                'status' => 'backlog',
                'category' => 'Action-RPG',
                'platforms' => ['PC', 'PS5', 'Switch'],
            ],
            [
                'title' => 'Sekiro: Shadows Die Twice',
                'synopsis' => 'Un jeu d\'action-aventure exigeant dans le Japon de l\'ère Sengoku centré sur la parade au sabre.',
                'release_year' => 2019,
                'rating' => 9.6,
                'playtime_hours' => 60,
                'cover_url' => 'https://via.assets.so/game.png?id=5&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'completed',
                'category' => 'Action-RPG',
                'platforms' => ['PC', 'PS4', 'Xbox Series'],
            ],
            [
                'title' => 'Hades',
                'synopsis' => 'Tentez de vous échapper des Enfers grecs dans ce roguelike nerveux à la narration dynamique.',
                'release_year' => 2020,
                'rating' => 9.3,
                'playtime_hours' => 55,
                'cover_url' => 'https://via.assets.so/game.png?id=6&q=95&w=300&h=450&fit=cover',
                'featured' => false,
                'status' => 'playing',
                'category' => 'Roguelike',
                'platforms' => ['PC', 'Switch', 'PS5'],
            ],
        ];

        foreach ($games as $gameData) {
            $platformNames = $gameData['platforms'];
            $categoryName = $gameData['category'];

            unset($gameData['platforms'], $gameData['category']);
            $gameData['category_id'] = $categories[$categoryName];

            $game = Game::create($gameData);

            $platformIds = collect($platformNames)
                ->map(fn (string $name) => $platforms[$name])
                ->all();

            $game->platforms()->attach($platformIds);
        }

        $allCategories = Category::all();
        $allPlatforms = Platform::all();

        Game::factory()
            ->count(17)
            ->recycle($allCategories)
            ->create()
            ->each(fn (Game $game) => $game->platforms()->attach(
                $allPlatforms->random(rand(1, 3))->pluck('id')
            ));

        Game::factory()
            ->count(3)
            ->featured()
            ->recycle($allCategories)
            ->create()
            ->each(fn (Game $game) => $game->platforms()->attach(
                $allPlatforms->random(rand(1, 3))->pluck('id')
            ));
    }
}

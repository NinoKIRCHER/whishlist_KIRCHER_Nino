<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Action-RPG',
            'RPG / FPS',
            'Metroidvania',
            'Roguelike',
            'Survival Horror',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}

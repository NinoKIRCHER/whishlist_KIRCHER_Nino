<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = [
            'PC',
            'PS5',
            'Xbox Series',
            'Switch',
            'PS4',
        ];

        foreach ($platforms as $name) {
            Platform::create(['name' => $name]);
        }
    }
}

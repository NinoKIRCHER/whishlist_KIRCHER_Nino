<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Joueur démo',
            'email' => 'demo@wishflix.com',
            'password' => 'demo1234',
        ]);

        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@wishflix.com',
            'password' => 'admin1234',
            'is_admin' => true,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Support\Str;


class CreateProyectosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cogemos el primer usuario (o cree uno antes)
        $user = User::first();

        if (! $user) {
            $this->command->warn('No hay usuarios. ProjectSeeder no ha hecho nada.');
            return;
        }

        $projects = [
            'Legendary Alien',
            'Space Hulk Death Angel / Deep Rock Galactic',
            'WH Quest – El juego de cartas',
        ];

        foreach ($projects as $name) {
            Proyecto::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $name,
                ],
                [
                    'slug' => Str::slug($name),
                    'description' => 'Proyecto de ejemplo para Cardgust',
                ]
            );
        }
    }




}

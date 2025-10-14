<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
    $tags = ['Naturaleza', 'Arquitectura', 'Retrato', 'Urbano', 'Animales'];
    foreach ($tags as $name) {
    Tag::create(['name' => $name]);
        }
    }
}

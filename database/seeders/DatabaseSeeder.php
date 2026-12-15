<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Point d'entrée des seeders : appelle les autres seeders dans l'ordre.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PosteSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // L'ordre est important :
        // 1. Cours d'abord
        // 2. Audios ensuite (Observer met à jour les stats)
        $this->call([
            CourseSeeder::class,
            AudioSeeder::class,
        ]);
    }
}
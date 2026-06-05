<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // Vider la table avant de remplir
        Course::truncate();

        $courses = [
            [
                'titre'       => 'Les Fondements de la Foi',
                'description' => 'Découvrez les bases essentielles de la foi chrétienne à travers des enseignements audio clairs et profonds. Ce cours est idéal pour les nouveaux croyants comme pour ceux qui souhaitent approfondir leurs connaissances.',
                'image_url'   => 'https://images.unsplash.com/photo-1504052434569-70ad5836ab65?w=800',
                'duree_totale'  => 0, // calculé par l'Observer
                'nombre_lecons' => 0, // calculé par l'Observer
                'ordre'       => 1,
            ],
            [
                'titre'       => 'Le Saint-Esprit',
                'description' => 'Une étude approfondie sur la personne et l\'œuvre du Saint-Esprit dans la vie du croyant. Apprenez à reconnaître sa voix et à marcher selon son guidement au quotidien.',
                'image_url'   => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800',
                'duree_totale'  => 0,
                'nombre_lecons' => 0,
                'ordre'       => 2,
            ],
            [
                'titre'       => 'La Prière',
                'description' => 'Apprenez à développer une vie de prière efficace et transformatrice. Des principes pratiques pour une communion profonde avec Dieu au travers de la prière.',
                'image_url'   => 'https://images.unsplash.com/photo-1518173946687-a4c8892bbd9f?w=800',
                'duree_totale'  => 0,
                'nombre_lecons' => 0,
                'ordre'       => 3,
            ],
            [
                'titre'       => 'L\'Évangile de Jean',
                'description' => 'Parcourez le quatrième évangile verset par verset pour une compréhension profonde du ministère de Jésus-Christ et de son amour infini pour l\'humanité.',
                'image_url'   => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800',
                'duree_totale'  => 0,
                'nombre_lecons' => 0,
                'ordre'       => 4,
            ],
            [
                'titre'       => 'Le Baptême',
                'description' => 'Comprendre la signification profonde du baptême dans la vie du croyant. Ce cours explore les fondements bibliques et l\'importance de cet acte de foi.',
                'image_url'   => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800',
                'duree_totale'  => 0,
                'nombre_lecons' => 0,
                'ordre'       => 5,
            ],
            [
                'titre'       => 'La Grâce de Dieu',
                'description' => 'Une exploration biblique de la grâce divine et de son impact transformateur dans la vie du croyant. Découvrez comment vivre pleinement sous la grâce de Dieu.',
                'image_url'   => 'https://images.unsplash.com/photo-1490730141103-6cac27aaab94?w=800',
                'duree_totale'  => 0,
                'nombre_lecons' => 0,
                'ordre'       => 6,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }

        $this->command->info('✅ ' . count($courses) . ' cours créés.');
    }
}
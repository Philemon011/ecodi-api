<?php

namespace Database\Seeders;

use App\Models\Audio;
use App\Models\Course;
use Illuminate\Database\Seeder;

class AudioSeeder extends Seeder
{
    public function run(): void
    {
        // Vider la table avant de remplir
        Audio::truncate();

        // ─── Cours 1 : Les Fondements de la Foi ──────
        $course1 = Course::where('ordre', 1)->first();
        $this->createAudios($course1->id, [
            [
                'titre'     => 'Introduction à la Foi',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'duree'     => 180,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'La Foi et les Œuvres',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'duree'     => 240,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'Grandir dans la Foi',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'duree'     => 200,
                'ordre'     => 3,
            ],
            [
                'titre'     => 'La Foi victorieuse',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'duree'     => 220,
                'ordre'     => 4,
            ],
        ]);

        // ─── Cours 2 : Le Saint-Esprit ────────────────
        $course2 = Course::where('ordre', 2)->first();
        $this->createAudios($course2->id, [
            [
                'titre'     => 'Qui est le Saint-Esprit ?',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
                'duree'     => 300,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'Les dons du Saint-Esprit',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3',
                'duree'     => 280,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'Marcher dans l\'Esprit',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3',
                'duree'     => 260,
                'ordre'     => 3,
            ],
        ]);

        // ─── Cours 3 : La Prière ──────────────────────
        $course3 = Course::where('ordre', 3)->first();
        $this->createAudios($course3->id, [
            [
                'titre'     => 'Pourquoi prier ?',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3',
                'duree'     => 190,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'Comment prier efficacement',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-9.mp3',
                'duree'     => 210,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'La prière de foi',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3',
                'duree'     => 230,
                'ordre'     => 3,
            ],
        ]);

        // ─── Cours 4 : L'Évangile de Jean ────────────
        $course4 = Course::where('ordre', 4)->first();
        $this->createAudios($course4->id, [
            [
                'titre'     => 'Jean chapitre 1 — Le Verbe',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-11.mp3',
                'duree'     => 350,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'Jean chapitre 3 — La Nouvelle Naissance',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-12.mp3',
                'duree'     => 320,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'Jean chapitre 11 — La Résurrection',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-13.mp3',
                'duree'     => 380,
                'ordre'     => 3,
            ],
            [
                'titre'     => 'Jean chapitre 21 — Le Recommissionnement',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-14.mp3',
                'duree'     => 290,
                'ordre'     => 4,
            ],
        ]);

        // ─── Cours 5 : Le Baptême ─────────────────────
        $course5 = Course::where('ordre', 5)->first();
        $this->createAudios($course5->id, [
            [
                'titre'     => 'Signification du Baptême',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-15.mp3',
                'duree'     => 270,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'Le Baptême dans la Bible',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-16.mp3',
                'duree'     => 310,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'Vivre après le Baptême',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'duree'     => 250,
                'ordre'     => 3,
            ],
        ]);

        // ─── Cours 6 : La Grâce de Dieu ──────────────
        $course6 = Course::where('ordre', 6)->first();
        $this->createAudios($course6->id, [
            [
                'titre'     => 'Qu\'est-ce que la Grâce ?',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'duree'     => 290,
                'ordre'     => 1,
            ],
            [
                'titre'     => 'La Grâce et le Pardon',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'duree'     => 330,
                'ordre'     => 2,
            ],
            [
                'titre'     => 'Vivre sous la Grâce',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'duree'     => 280,
                'ordre'     => 3,
            ],
            [
                'titre'     => 'La Grâce suffisante',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
                'duree'     => 260,
                'ordre'     => 4,
            ],
        ]);

        $total = Audio::count();
        $this->command->info("✅ {$total} audios créés.");
    }

    // ─── Helper : créer les audios d'un cours ─────────
    private function createAudios(int $courseId, array $audios): void
    {
        foreach ($audios as $audio) {
            Audio::create([
                'course_id' => $courseId,
                'titre'     => $audio['titre'],
                'audio_url' => $audio['audio_url'],
                'duree'     => $audio['duree'],
                'ordre'     => $audio['ordre'],
            ]);
        }
    }
}
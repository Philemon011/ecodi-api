<?php

namespace App\Console\Commands;

use App\Models\Audio;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class UploadAudio extends Command
{
    protected $signature = 'audio:upload
                            {file : Chemin du fichier MP3}
                            {audio_id : ID de l\'audio dans la base}';

    protected $description = 'Uploader un fichier audio et mettre à jour la base';

    public function handle(): void
    {
        $filePath = $this->argument('file');
        $audioId  = $this->argument('audio_id');

        // Vérifier que le fichier existe
        if (!file_exists($filePath)) {
            $this->error("❌ Fichier introuvable : {$filePath}");
            return;
        }

        // Vérifier que l'audio existe
        $audio = Audio::find($audioId);
        if (!$audio) {
            $this->error("❌ Audio introuvable : ID {$audioId}");
            return;
        }

        // Nom du fichier
        $fileName = "audio_{$audioId}_" . time() . '.mp3';

        // Uploader dans storage/app/public/audios/
        $path = Storage::disk('public')->putFileAs(
            'audios',
            $filePath,
            $fileName
        );

        // URL publique
        $url = Storage::disk('public')->url($path);

        // Mettre à jour la base
        $audio->update(['audio_url' => $url]);

        $this->info("✅ Audio uploadé : {$url}");
    }
}
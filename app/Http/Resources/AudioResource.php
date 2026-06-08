<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AudioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Générer l'URL correcte selon le type de stockage
        $audioUrl = $this->getAudioUrl();

        return [
            'id'             => $this->id,
            'course_id'      => $this->course_id,
            'titre'          => $this->titre,
            'audio_url'      => $audioUrl,
            'duree'          => $this->duree,
            'duree_formatee' => $this->duree_formatee,
            'ordre'          => $this->ordre,
        ];
    }

    private function getAudioUrl(): string
    {
        $url = $this->audio_url;

        // Si c'est déjà une URL complète → retourner tel quel
        if (str_starts_with($url, 'http')) {
            return $url;
        }

        // Sinon → générer l'URL depuis le storage
        return Storage::disk('public')->url($url);
    }
}
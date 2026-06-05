<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AudioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'course_id'      => $this->course_id,
            'titre'          => $this->titre,
            'audio_url'      => $this->audio_url,
            'duree'          => $this->duree,
            'duree_formatee' => $this->duree_formatee,
            'ordre'          => $this->ordre,
        ];
    }
}
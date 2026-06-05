<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'titre'         => $this->titre,
            'description'   => $this->description,
            'image_url'     => $this->image_url,
            'duree_totale'  => $this->duree_totale,
            'duree_formatee'=> $this->duree_formatee,
            'nombre_lecons' => $this->nombre_lecons,
            'ordre'         => $this->ordre,
            'created_at'    => $this->created_at,
        ];
    }
}
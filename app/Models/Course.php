<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // ─── Champs modifiables ───────────────────────────
    protected $fillable = [
        'titre',
        'description',
        'image_url',
        'duree_totale',
        'nombre_lecons',
        'ordre',
    ];

    // ─── Casting des types ────────────────────────────
    protected $casts = [
        'duree_totale'  => 'integer',
        'nombre_lecons' => 'integer',
        'ordre'         => 'integer',
    ];

    // ─── Relation : un cours a plusieurs audios ───────
    public function audios()
    {
        return $this->hasMany(Audio::class)
                    ->orderBy('ordre');
    }

    // ─── Accesseur : durée formatée ───────────────────
    public function getDureeFormateeAttribute(): string
    {
        $h = intdiv($this->duree_totale, 3600);
        $m = intdiv($this->duree_totale % 3600, 60);

        if ($h > 0) return "{$h}h {$m}min";
        return "{$m}min";
    }

    // ─── Scope : trier par ordre ──────────────────────
    public function scopeOrdered($query)
    {
        return $query->orderBy('ordre');
    }

    // ─── Mettre à jour les stats du cours ────────────
    public function updateStats(): void
    {
        $this->update([
            'nombre_lecons' => $this->audios()->count(),
            'duree_totale'  => $this->audios()->sum('duree'),
        ]);
    }
}
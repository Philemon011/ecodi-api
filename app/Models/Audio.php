<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audio extends Model
{
    use HasFactory;
     protected $table = 'audios';

    // ─── Champs modifiables ───────────────────────────
    protected $fillable = [
        'course_id',
        'titre',
        'audio_url',
        'duree',
        'ordre',
    ];

    // ─── Casting des types ────────────────────────────
    protected $casts = [
        'course_id' => 'integer',
        'duree'     => 'integer',
        'ordre'     => 'integer',
    ];

    // ─── Relation : un audio appartient à un cours ────
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Accesseur : durée formatée ───────────────────
    public function getDureeFormateeAttribute(): string
    {
        $h = intdiv($this->duree, 3600);
        $m = intdiv($this->duree % 3600, 60);
        $s = $this->duree % 60;

        if ($h > 0) {
            return "{$h}h " . str_pad($m, 2, '0', STR_PAD_LEFT) . "min";
        }
        if ($m > 0) {
            return "{$m}min " . str_pad($s, 2, '0', STR_PAD_LEFT) . "s";
        }
        return "{$s}s";
    }

    // ─── Scope : trier par ordre ──────────────────────
    public function scopeOrdered($query)
    {
        return $query->orderBy('ordre');
    }
}
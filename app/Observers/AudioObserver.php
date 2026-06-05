<?php

namespace App\Observers;

use App\Models\Audio;

class AudioObserver
{
    // Audio créé → recalculer les stats du cours
    public function created(Audio $audio): void
    {
        $audio->course->updateStats();
    }

    // Audio modifié → recalculer les stats du cours
    public function updated(Audio $audio): void
    {
        $audio->course->updateStats();
    }

    // Audio supprimé → recalculer les stats du cours
    public function deleted(Audio $audio): void
    {
        $audio->course->updateStats();
    }
}
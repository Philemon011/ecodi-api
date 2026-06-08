<?php

use App\Http\Controllers\Api\AudioController;
use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ─── Cours ───────────────────────────────────────
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);

    // ─── Audios ──────────────────────────────────────
    Route::get('/audios/{courseId}', [AudioController::class, 'byCourse']);
    Route::get('/audios/detail/{id}', [AudioController::class, 'show']);

    // ─── Recherche ───────────────────────────────────
    Route::get('/search', [CourseController::class, 'search']);

});
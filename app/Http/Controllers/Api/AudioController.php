<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AudioResource;
use App\Models\Audio;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    // GET /api/v1/audios/{courseId}
    public function byCourse(int $courseId): AnonymousResourceCollection|JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Cours introuvable',
            ], 404);
        }

        $audios = $course->audios()->ordered()->get();

        return AudioResource::collection($audios);
    }

    // GET /api/v1/audios/detail/{id}
    public function show(int $id): AudioResource|JsonResponse
    {
        $audio = Audio::find($id);

        if (!$audio) {
            return response()->json([
                'message' => 'Audio introuvable',
            ], 404);
        }

        return new AudioResource($audio);
    }

    // POST /api/v1/audios/{id}/upload
    public function upload(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:mp3,mpeg,wav|max:102400',
        ]);

        $audio = Audio::find($id);
        if (!$audio) {
            return response()->json([
                'message' => 'Audio introuvable',
            ], 404);
        }

        // Supprimer l'ancien fichier si local
        if (!str_starts_with($audio->audio_url, 'http')) {
            Storage::disk('public')->delete($audio->audio_url);
        }

        // Stocker le nouveau fichier
        $fileName = "audio_{$id}_" . time() . '.mp3';
        $path = $request->file('file')->storeAs(
            'audios',
            $fileName,
            'public'
        );

        $url = Storage::disk('public')->url($path);
        $audio->update(['audio_url' => $url]);

        return response()->json([
            'message'   => 'Audio uploadé avec succès',
            'audio_url' => $url,
        ]);
    }
}
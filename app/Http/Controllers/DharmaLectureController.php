<?php

namespace App\Http\Controllers;

use App\Models\DharmaLecture;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DharmaLectureController extends Controller
{
    public function audio(DharmaLecture $lecture): BinaryFileResponse
    {
        abort_unless($lecture->isPublished(), 404);

        $absolutePath = $this->resolveAudioFile($lecture);
        abort_unless($absolutePath !== null, 404);

        return response()->file($absolutePath, [
            'Content-Type' => $this->mimeType($absolutePath),
            'Content-Disposition' => 'inline; filename="' . basename($absolutePath) . '"',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    private function resolveAudioFile(DharmaLecture $lecture): ?string
    {
        $path = trim((string) $lecture->audio_path);
        if ($path === '') {
            return null;
        }

        $candidates = [];

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return null;
        }

        if (Str::startsWith($path, '/storage/')) {
            $candidates[] = public_path(ltrim($path, '/'));
            $candidates[] = storage_path('app/public/' . ltrim(Str::after($path, '/storage/'), '/'));
        } elseif (Str::startsWith($path, '/')) {
            $candidates[] = public_path(ltrim($path, '/'));
        } else {
            $candidates[] = storage_path('app/public/' . ltrim($path, '/'));
            $candidates[] = Storage::disk('public')->path(ltrim($path, '/'));
        }

        foreach (array_unique($candidates) as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function mimeType(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'm4a' => 'audio/mp4',
            'wav' => 'audio/wav',
            default => 'audio/mpeg',
        };
    }
}

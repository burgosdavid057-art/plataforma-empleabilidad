<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CvUploadService
{
    public function store(UploadedFile $file, int $userId): array
    {
        $uuid     = Str::uuid()->toString();
        $path     = "cvs/{$userId}/{$uuid}.pdf";

        Storage::disk('private')->put($path, file_get_contents($file->getRealPath()));

        return [
            'cv_path'          => $path,
            'cv_original_name' => $file->getClientOriginalName(),
        ];
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('private')->exists($path)) {
            Storage::disk('private')->delete($path);
        }
    }
}

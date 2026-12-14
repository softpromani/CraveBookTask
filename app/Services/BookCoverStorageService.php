<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BookCoverStorageService
{
    public function store(UploadedFile $file): string
    {
        return $file->store('covers', 'public');
    }

    public function replace(?string $existingPath, UploadedFile $newFile): string
    {
        $this->delete($existingPath);

        return $this->store($newFile);
    }

    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

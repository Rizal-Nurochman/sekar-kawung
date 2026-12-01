<?php

namespace App\Actions\Admin;

use App\Models\Boundary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class UpdateBoundaryImage
{
    public function handle(Boundary $boundary, UploadedFile $image): void
    {
        $oldPath = $boundary->image_path;
        $newPath = $image->storePublicly('boundaries', 'public');

        if ($newPath === false) {
            throw new RuntimeException('Gambar gagal disimpan. Coba lagi.');
        }

        try {
            $boundary->image_path = $newPath;
            $boundary->save();
        } catch (Throwable $e) {
            Storage::disk('public')->delete($newPath);

            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}

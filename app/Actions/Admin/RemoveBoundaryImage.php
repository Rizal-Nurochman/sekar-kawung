<?php

namespace App\Actions\Admin;

use App\Models\Boundary;
use Illuminate\Support\Facades\Storage;

class RemoveBoundaryImage
{
    public function handle(Boundary $boundary): void
    {
        $path = $boundary->image_path;

        if (! $path) {
            return;
        }

        $boundary->image_path = null;
        $boundary->save();

        Storage::disk('public')->delete($path);
    }
}

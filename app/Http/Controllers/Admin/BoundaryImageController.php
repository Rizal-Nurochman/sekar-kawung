<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\RemoveBoundaryImage;
use App\Actions\Admin\UpdateBoundaryImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoundaryImageRequest;
use App\Models\Boundary;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class BoundaryImageController extends Controller
{
    public function index(): View
    {
        $boundaries = Boundary::query()
            ->with('scheme')
            ->orderBy('scheme_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $imagesCount = $boundaries->whereNotNull('image_path')->count();

        return view('admin.boundary-images.index', [
            'boundaries' => $boundaries,
            'imagesCount' => $imagesCount,
        ]);
    }

    public function update(
        BoundaryImageRequest $request,
        Boundary $boundary,
        UpdateBoundaryImage $update
    ): RedirectResponse {
        if ($request->boolean('remove_image')) {
            (new RemoveBoundaryImage)->handle($boundary);

            return redirect()
                ->route('admin.boundary-images.index')
                ->with('status', 'Gambar berhasil dihapus.');
        }

        if ($request->hasFile($request->imageField())) {
            try {
                $update->handle($boundary, $request->imageFile());
            } catch (RuntimeException $exception) {
                return back()->withErrors(['general' => $exception->getMessage()])->withInput();
            }

            return redirect()
                ->route('admin.boundary-images.index')
                ->with('status', 'Gambar berhasil disimpan.');
        }

        return redirect()
            ->route('admin.boundary-images.index')
            ->with('status', 'Tidak ada perubahan pada gambar.');
    }

    public function destroy(
        Boundary $boundary,
        RemoveBoundaryImage $remove
    ): RedirectResponse {
        $remove->handle($boundary);

        return redirect()
            ->route('admin.boundary-images.index')
            ->with('status', 'Gambar berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Superadmin;

use App\Actions\Admin\DeleteMasterRecord;
use App\Actions\Admin\UpsertMasterRecord;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoundaryRequest;
use App\Models\Boundary;
use App\Models\Scheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class BoundaryController extends Controller
{
    public function indexForScheme(Scheme $scheme): View
    {
        $boundaries = $scheme->boundaries()->withCount('processes')->orderBy('sort_order')->orderBy('id')->paginate(20);

        return view('superadmin.schemes.show', compact('scheme', 'boundaries'));
    }

    public function createForScheme(Scheme $scheme): View
    {
        return view('superadmin.boundaries.create', compact('scheme'));
    }

    public function storeForScheme(BoundaryRequest $request, Scheme $scheme, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        $data['scheme_id'] = $scheme->id;
        $data['sort_order'] = $data['sort_order'] ?? $this->nextSortOrder(Boundary::class, 'scheme_id', $scheme->id);

        $upsert->handle(Boundary::class, $data);

        return redirect()->route('superadmin.schemes.show', $scheme)->with('status', 'Boundary berhasil ditambahkan.');
    }

    public function show(Boundary $boundary): View
    {
        $scheme = $boundary->scheme;
        $q = trim((string) request('q', ''));
        $processes = $boundary->processes()
            ->withCount('activities')
            ->when($q !== '', fn ($qq) => $qq->whereLike('description', "%{$q}%"))
            ->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();

        return view('superadmin.boundaries.show', compact('boundary', 'scheme', 'processes'));
    }

    public function edit(Boundary $boundary): View
    {
        $schemes = Scheme::query()->orderBy('sort_order')->orderBy('id')->get();
        $scheme = $boundary->scheme;

        return view('superadmin.boundaries.edit', compact('boundary', 'schemes', 'scheme'));
    }

    public function update(BoundaryRequest $request, Boundary $boundary, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            unset($data['sort_order']);
        }

        $upsert->handle(Boundary::class, $data, $boundary);

        return redirect()->route('superadmin.schemes.show', $boundary->scheme_id)->with('status', 'Boundary berhasil diperbarui.');
    }

    public function destroy(Boundary $boundary, DeleteMasterRecord $delete): RedirectResponse
    {
        $schemeId = $boundary->scheme_id;

        try {
            $delete->handle($boundary);
        } catch (RuntimeException $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }

        return redirect()->route('superadmin.schemes.show', $schemeId)->with('status', 'Boundary berhasil dihapus.');
    }

    private function nextSortOrder(string $modelClass, string $parentColumn, int $parentId): int
    {
        $max = $modelClass::where($parentColumn, $parentId)->max('sort_order');

        return $max === null ? 0 : (int) $max + 10;
    }
}

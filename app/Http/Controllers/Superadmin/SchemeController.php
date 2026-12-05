<?php

namespace App\Http\Controllers\Superadmin;

use App\Actions\Admin\DeleteMasterRecord;
use App\Actions\Admin\UpsertMasterRecord;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchemeRequest;
use App\Models\Scheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class SchemeController extends Controller
{
    public function index(): View
    {
        $q = trim((string) request('q', ''));
        $schemes = Scheme::query()
            ->withCount('boundaries')
            ->when($q !== '', fn ($qq) => $qq->whereLike('description', "%{$q}%"))
            ->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();

        return view('superadmin.schemes.index', compact('schemes'));
    }

    public function show(Scheme $scheme): View
    {
        $q = trim((string) request('q', ''));
        $boundaries = $scheme->boundaries()
            ->withCount('processes')
            ->when($q !== '', fn ($qq) => $qq->whereLike('description', "%{$q}%"))
            ->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();

        return view('superadmin.schemes.show', compact('scheme', 'boundaries'));
    }

    public function create(): View
    {
        return view('superadmin.schemes.create');
    }

    public function store(SchemeRequest $request, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? $this->nextSortOrder(Scheme::class, null, null);

        $upsert->handle(Scheme::class, $data);

        return redirect()->route('superadmin.schemes.index')->with('status', 'Skema berhasil ditambahkan.');
    }

    public function edit(Scheme $scheme): View
    {
        return view('superadmin.schemes.edit', compact('scheme'));
    }

    public function update(SchemeRequest $request, Scheme $scheme, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        // Keep existing sort_order if not provided
        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            unset($data['sort_order']);
        }

        $upsert->handle(Scheme::class, $data, $scheme);

        return redirect()->route('superadmin.schemes.index')->with('status', 'Skema berhasil diperbarui.');
    }

    public function destroy(Scheme $scheme, DeleteMasterRecord $delete): RedirectResponse
    {
        try {
            $delete->handle($scheme);
        } catch (RuntimeException $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }

        return redirect()->route('superadmin.schemes.index')->with('status', 'Skema berhasil dihapus.');
    }

    private function nextSortOrder(string $modelClass, ?string $parentColumn, ?int $parentId): int
    {
        $query = $modelClass::query();
        if ($parentColumn !== null && $parentId !== null) {
            $query->where($parentColumn, $parentId);
        }
        $max = $query->max('sort_order');

        return $max === null ? 0 : (int) $max + 10;
    }
}

<?php

namespace App\Http\Controllers\Superadmin;

use App\Actions\Admin\DeleteMasterRecord;
use App\Actions\Admin\UpsertMasterRecord;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessRequest;
use App\Models\Boundary;
use App\Models\Process;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class ProcessController extends Controller
{
    public function indexForBoundary(Boundary $boundary): View
    {
        $processes = $boundary->processes()->withCount('activities')->orderBy('sort_order')->orderBy('id')->paginate(20);
        $scheme = $boundary->scheme;

        return view('superadmin.boundaries.show', compact('boundary', 'scheme', 'processes'));
    }

    public function createForBoundary(Boundary $boundary): View
    {
        $scheme = $boundary->scheme;

        return view('superadmin.processes.create', compact('boundary', 'scheme'));
    }

    public function storeForBoundary(ProcessRequest $request, Boundary $boundary, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        $data['boundary_id'] = $boundary->id;
        $data['sort_order'] = $data['sort_order'] ?? $this->nextSortOrder(Process::class, 'boundary_id', $boundary->id);

        $upsert->handle(Process::class, $data);

        return redirect()->route('superadmin.boundaries.show', $boundary)->with('status', 'Proses berhasil ditambahkan.');
    }

    public function show(Process $process): View
    {
        $boundary = $process->boundary;
        $scheme = $boundary?->scheme;
        $q = trim((string) request('q', ''));
        $activities = $process->activities()
            ->with(['activityUnit', 'emissionFactor'])
            ->withCount('options')
            ->when($q !== '', fn ($qq) => $qq->whereLike('description', "%{$q}%"))
            ->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();

        return view('superadmin.processes.show', compact('process', 'boundary', 'scheme', 'activities'));
    }

    public function edit(Process $process): View
    {
        $boundaries = Boundary::query()->orderBy('sort_order')->orderBy('id')->get();
        $boundary = $process->boundary;
        $scheme = $boundary?->scheme;

        return view('superadmin.processes.edit', compact('process', 'boundaries', 'boundary', 'scheme'));
    }

    public function update(ProcessRequest $request, Process $process, UpsertMasterRecord $upsert): RedirectResponse
    {
        $data = $request->validated();
        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            unset($data['sort_order']);
        }

        $upsert->handle(Process::class, $data, $process);

        return redirect()->route('superadmin.boundaries.show', $process->boundary_id)->with('status', 'Proses berhasil diperbarui.');
    }

    public function destroy(Process $process, DeleteMasterRecord $delete): RedirectResponse
    {
        $boundaryId = $process->boundary_id;

        try {
            $delete->handle($process);
        } catch (RuntimeException $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }

        return redirect()->route('superadmin.boundaries.show', $boundaryId)->with('status', 'Proses berhasil dihapus.');
    }

    private function nextSortOrder(string $modelClass, string $parentColumn, int $parentId): int
    {
        $max = $modelClass::where($parentColumn, $parentId)->max('sort_order');

        return $max === null ? 0 : (int) $max + 10;
    }
}

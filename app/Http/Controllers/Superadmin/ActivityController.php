<?php

namespace App\Http\Controllers\Superadmin;

use App\Actions\Admin\DeleteMasterRecord;
use App\Actions\Admin\UpsertMasterRecord;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ActivityRequest;
use App\Models\Activity;
use App\Models\ActivityUnit;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class ActivityController extends Controller
{
    public function indexForProcess(Process $process): View
    {
        $activities = $process->activities()
            ->with(['activityUnit', 'emissionFactor'])
            ->withCount('options')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20);

        $boundary = $process->boundary;
        $scheme = $boundary?->scheme;

        return view('superadmin.processes.show', compact('process', 'boundary', 'scheme', 'activities'));
    }

    public function createForProcess(Process $process): View
    {
        $units = ActivityUnit::query()->orderBy('id')->get();
        $factors = EmissionFactor::query()->orderBy('id')->get();
        $options = Option::query()->with(['activityUnit', 'emissionFactor'])->orderBy('id')->limit(100)->get();
        $boundary = $process->boundary;
        $scheme = $boundary?->scheme;

        return view('superadmin.activities.create', compact('process', 'boundary', 'scheme', 'units', 'factors', 'options'));
    }

    public function storeForProcess(ActivityRequest $request, Process $process, UpsertMasterRecord $upsert): RedirectResponse
    {
        $validated = $request->validated();
        $data = collect($validated)->only(['activity_unit_id', 'emission_factor_id', 'description', 'sort_order'])->all();
        $data['process_id'] = $process->id;
        $data['sort_order'] = $data['sort_order'] ?? $this->nextSortOrder(Activity::class, 'process_id', $process->id);

        /** @var Activity $activity */
        $activity = $upsert->handle(Activity::class, $data);

        if (array_key_exists('option_ids', $validated)) {
            $activity->options()->sync($validated['option_ids'] ?? []);
        }

        return redirect()->route('superadmin.processes.show', $process)->with('status', 'Aktivitas berhasil ditambahkan.');
    }

    public function edit(Activity $activity): View
    {
        $processes = Process::query()->orderBy('sort_order')->orderBy('id')->get();
        $units = ActivityUnit::query()->orderBy('id')->get();
        $factors = EmissionFactor::query()->orderBy('id')->get();
        $options = Option::query()->with(['activityUnit', 'emissionFactor'])->orderBy('id')->limit(100)->get();
        $process = $activity->process;
        $boundary = $process?->boundary;
        $scheme = $boundary?->scheme;
        $selectedOptionIds = $activity->options()->pluck('options.id')->all();

        return view('superadmin.activities.edit', compact('activity', 'processes', 'process', 'boundary', 'scheme', 'units', 'factors', 'options', 'selectedOptionIds'));
    }

    public function update(ActivityRequest $request, Activity $activity, UpsertMasterRecord $upsert): RedirectResponse
    {
        $validated = $request->validated();
        $data = collect($validated)->only(['process_id', 'activity_unit_id', 'emission_factor_id', 'description', 'sort_order'])->all();

        if (! array_key_exists('sort_order', $data) || $data['sort_order'] === null) {
            unset($data['sort_order']);
        }

        $upsert->handle(Activity::class, $data, $activity);

        if (array_key_exists('option_ids', $validated)) {
            $activity->options()->sync($validated['option_ids'] ?? []);
        }

        // Redirect back to process show if process known, else legacy
        $processId = $activity->process_id;
        if ($processId) {
            return redirect()->route('superadmin.processes.show', $processId)->with('status', 'Aktivitas berhasil diperbarui.');
        }

        return redirect()->route('superadmin.schemes.index')->with('status', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(Activity $activity, DeleteMasterRecord $delete): RedirectResponse
    {
        $processId = $activity->process_id;

        try {
            $delete->handle($activity);
        } catch (RuntimeException $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }

        if ($processId) {
            return redirect()->route('superadmin.processes.show', $processId)->with('status', 'Aktivitas berhasil dihapus.');
        }

        return redirect()->route('superadmin.schemes.index')->with('status', 'Aktivitas berhasil dihapus.');
    }

    private function nextSortOrder(string $modelClass, string $parentColumn, int $parentId): int
    {
        $max = $modelClass::where($parentColumn, $parentId)->max('sort_order');

        return $max === null ? 0 : (int) $max + 10;
    }
}

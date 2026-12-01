<?php

namespace App\Http\Controllers\Public;

use App\Actions\Public\CalculatorWizard;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CalculatorStepRequest;
use App\Http\Requests\Public\CalculatorCustomRequest;
use App\Models\Activity;
use App\Models\Scheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function edit(CalculatorWizard $wizard): View
    {
        $schemes = Scheme::query()->orderBy('sort_order')->orderBy('id')->get();
        $state = $wizard->state();

        // Custom mode branch
        if ($wizard->isCustomMode()) {
            $selectedSchemeId = CalculatorWizard::CUSTOM_SENTINEL;
            $isAtReview = $wizard->isCustomAtReview();

            if ($isAtReview) {
                $review = $wizard->customReviewData();

                return view('landing.calculator.edit', [
                    'mode' => 'custom-review',
                    'totalSteps' => 0,
                    'review' => $review,
                    'schemes' => $schemes,
                    'selectedSchemeId' => $selectedSchemeId,
                    'isCustomMode' => true,
                ]);
            }

            $customEntries = $wizard->customEntries();
            $activityLibrary = $this->activityLibrary();

            return view('landing.calculator.edit', [
                'mode' => 'custom',
                'totalSteps' => 0,
                'schemes' => $schemes,
                'selectedSchemeId' => $selectedSchemeId,
                'customEntries' => $customEntries,
                'activityLibrary' => $activityLibrary,
                'isCustomMode' => true,
            ]);
        }

        $ordered = $wizard->orderedBoundaries();
        $totalSteps = $ordered->count();
        $selectedSchemeId = $state['scheme_id'] ?? null;

        if ($totalSteps === 0) {
            return view('landing.calculator.edit', [
                'mode' => 'empty',
                'totalSteps' => 0,
                'schemes' => $schemes,
                'selectedSchemeId' => $selectedSchemeId,
                'isCustomMode' => false,
            ]);
        }

        if ($state === null) {
            return view('landing.calculator.edit', [
                'mode' => 'start',
                'totalSteps' => $totalSteps,
                'schemes' => $schemes,
                'selectedSchemeId' => $selectedSchemeId,
                'ordered' => $ordered,
                'isCustomMode' => false,
            ]);
        }

        $current = (int) $state['current'];

        if ($current >= $totalSteps) {
            $review = $wizard->reviewData();

            return view('landing.calculator.edit', [
                'mode' => 'review',
                'totalSteps' => $totalSteps,
                'review' => $review,
                'schemes' => $schemes,
                'selectedSchemeId' => $selectedSchemeId,
                'ordered' => $ordered,
                'isCustomMode' => false,
            ]);
        }

        $currentBoundary = $ordered->values()->get($current);

        if ($currentBoundary === null) {
            $wizard->reset();

            return view('landing.calculator.edit', [
                'mode' => 'empty',
                'totalSteps' => 0,
            ]);
        }

        $boundary = $wizard->boundaryWithInventory($currentBoundary);
        $entries = $state['entries'] ?? [];
        $baseByScheme = collect($wizard->baseTotals($boundary, $entries))->keyBy('id');

        $schemeTotals = $ordered->pluck('scheme')
            ->filter()
            ->unique('id')
            ->map(function ($scheme) use ($baseByScheme): array {
                $base = $baseByScheme->get($scheme->getKey());

                return [
                    'id' => (int) $scheme->getKey(),
                    'name' => (string) $scheme->description,
                    'total' => (float) ($base['total'] ?? 0),
                ];
            })
            ->values();

        return view('landing.calculator.edit', [
            'mode' => 'step',
            'totalSteps' => $totalSteps,
            'currentIndex' => $current,
            'boundary' => $boundary,
            'entries' => $entries,
            'schemeTotals' => $schemeTotals,
            'currentSchemeId' => (int) $boundary->scheme_id,
            'schemes' => $schemes,
            'selectedSchemeId' => $selectedSchemeId,
            'ordered' => $ordered,
            'isCustomMode' => false,
        ]);
    }

    public function start(Request $request, CalculatorWizard $wizard): RedirectResponse
    {
        // Accept both int (existing tests/clients) and string 'custom' sentinel
        $rawInput = $request->input('scheme_id');

        // Normalize empty string to null
        if ($rawInput === '') {
            $rawInput = null;
        }

        // Custom sentinel branch - string 'custom'
        if (is_string($rawInput) && $rawInput === CalculatorWizard::CUSTOM_SENTINEL) {
            $existingLive = $wizard->customEntries();
            $stash = $wizard->customStash();
            if (! $wizard->isCustomMode() && $existingLive === [] && $stash !== []) {
                $wizard->restoreCustomStash();
            } elseif (! $wizard->isCustomMode()) {
                $wizard->startCustom();
            }

            return redirect()->route('calculator');
        }

        // Validate as nullable integer for official schemes
        $validated = $request->validate([
            'scheme_id' => ['nullable', 'integer', 'exists:schemes,id'],
        ]);

        $rawSchemeId = $validated['scheme_id'] ?? null;

        // Custom sentinel handling already done above - this section only handles official switch

        // Official scheme: if leaving custom, stash it
        $schemeId = null;
        if ($rawSchemeId !== null && $rawSchemeId !== '') {
            $schemeId = (int) $rawSchemeId;
        }

        $wizard->start($schemeId);

        return redirect()->route('calculator');
    }

    public function step(CalculatorStepRequest $request, CalculatorWizard $wizard): RedirectResponse
    {
        $validated = $request->validated();
        $ordered = $wizard->orderedBoundaries();
        $totalSteps = $ordered->count();

        $state = $wizard->state();

        if ($state === null || $totalSteps === 0) {
            return redirect()->route('calculator');
        }

        $current = (int) $state['current'];
        $currentBoundary = $ordered->values()->get($current);

        if ($currentBoundary === null) {
            $wizard->reset();

            return redirect()->route('calculator');
        }

        if ((int) $validated['boundary_id'] !== (int) $currentBoundary->getKey()) {
            return redirect()->route('calculator')->withErrors([
                'general' => 'Langkah tidak sesuai urutan. Lanjutkan dari posisi tersimpan.',
            ]);
        }

        $fullBoundary = $wizard->boundaryWithInventory($currentBoundary);
        $wizard->saveStep($fullBoundary, $validated['items'] ?? []);

        $direction = $validated['direction'] === 'back' ? -1 : 1;
        $wizard->moveTo($current + $direction, $totalSteps);

        return redirect()->route('calculator');
    }

    public function customSave(CalculatorCustomRequest $request, CalculatorWizard $wizard): RedirectResponse
    {
        $validated = $request->validated();
        $wizard->saveCustomEntries($validated['items'] ?? []);

        return redirect()->route('calculator');
    }

    public function customReview(Request $request, CalculatorWizard $wizard): RedirectResponse
    {
        // Save first if items posted alongside, then switch to review mode
        $items = $request->input('items');
        if (is_array($items) && $items !== []) {
            // Reuse same normalization as customSave but without strict validation for quick nav
            // Validate via CalculatorCustomRequest would be overkill here; just normalize if needed
            $wizard->saveCustomEntries($items);
        }

        if (! $wizard->isCustomMode()) {
            $wizard->startCustom();
        }

        $wizard->setCustomAtReview(true);

        return redirect()->route('calculator');
    }

    public function backFromCustomReview(CalculatorWizard $wizard): RedirectResponse
    {
        if ($wizard->isCustomMode()) {
            $wizard->setCustomAtReview(false);
        }

        return redirect()->route('calculator');
    }

    public function backFromReview(CalculatorWizard $wizard): RedirectResponse
    {
        if ($wizard->isCustomMode()) {
            $wizard->setCustomAtReview(false);

            return redirect()->route('calculator');
        }

        $ordered = $wizard->orderedBoundaries();
        $state = $wizard->state();

        if ($state === null || $ordered->isEmpty()) {
            return redirect()->route('calculator');
        }

        $wizard->moveTo($ordered->count() - 1, $ordered->count());

        return redirect()->route('calculator');
    }

    public function reset(CalculatorWizard $wizard): RedirectResponse
    {
        $wizard->reset();

        return redirect()->route('calculator');
    }

    /**
     * Temporary fix: grouped by collapsed Process (10 unique), all warna listed.
     * Activities deduped inside each group by normalized description.
     *
     * @return array{
     *   flat: array<int, array{id: int, description: string, process: ?string, processKey: string, unit: string, ef: float, hasOptions: bool, isHeritage: bool, options: array}>,
     *   groups: array<int, array{key: string, name: string, count: int, activities: array}>
     * }
     */
    private function activityLibrary(): array
    {
        $activities = Activity::query()
            ->with([
                'activityUnit',
                'emissionFactor',
                'process',
                'options' => fn ($q) => $q->orderBy('options.id'),
                'options.activityUnit',
                'options.emissionFactor',
            ])
            ->orderBy('process_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $flat = $activities->map(function (Activity $activity): array {
            $hasOptions = $activity->options->isNotEmpty();
            $isHeritage = $activity->emission_factor_id === null && ! $hasOptions;
            $inputType = (string) ($activity->input_type ?? 'quantity');

            return [
                'id' => (int) $activity->getKey(),
                'description' => (string) $activity->description,
                'process' => $activity->process?->description ? (string) $activity->process->description : null,
                'processKey' => $this->normalizeProcessKey($activity->process?->description ?? ''),
                'processRaw' => $activity->process?->description ?? '',
                'unit' => (string) ($activity->activityUnit?->unit_name ?? ''),
                'ef' => (float) ($activity->emissionFactor?->ef_value ?? 0),
                'hasOptions' => $hasOptions,
                'isHeritage' => $isHeritage,
                'input_type' => $inputType,
                'is_boolean' => $inputType === 'boolean',
                'options' => $activity->options->map(fn ($opt) => [
                    'id' => (int) $opt->getKey(),
                    'description' => (string) $opt->description,
                    'unit' => (string) ($opt->activityUnit?->unit_name ?? $activity->activityUnit?->unit_name ?? ''),
                    'ef' => (float) ($opt->emissionFactor?->ef_value ?? 0),
                ])->values()->all(),
            ];
        })->values()->all();

        // For Kustom display: trim transport names to "Transport" (same EF across all transport rows, quantity x option EF)
        $flatForKustom = array_map(function (array $item): array {
            if ($this->isTransportActivity($item['description'])) {
                $item['description'] = 'Transport';
                $item['_transport'] = true;
            }

            return $item;
        }, $flat);

        // Group by processKey, dedupe activities inside each group by normalized description
        // After transport trim, all "Transport ke X" collapse to one "Transport" per group
        $grouped = [];
        $seenInGroup = []; // [processKey => [normDesc => true]]

        foreach ($flatForKustom as $item) {
            $pKey = $item['processKey'];
            if ($pKey === '') {
                $pKey = 'lainnya';
            }

            if (! isset($grouped[$pKey])) {
                $grouped[$pKey] = [
                    'key' => $pKey,
                    'name' => $item['processRaw'] ?: $item['process'] ?: 'Lainnya',
                    'rawNames' => [],
                    'activities' => [],
                ];
                $seenInGroup[$pKey] = [];
            }

            if (! in_array($item['processRaw'], $grouped[$pKey]['rawNames'], true) && $item['processRaw'] !== '') {
                $grouped[$pKey]['rawNames'][] = $item['processRaw'];
            }

            $normDesc = $this->normalizeActivityKey($item['description']);
            if (isset($seenInGroup[$pKey][$normDesc])) {
                continue;
            }
            $seenInGroup[$pKey][$normDesc] = true;

            $grouped[$pKey]['activities'][] = $item;
        }

        // Sort groups by desired order: budidaya first, then paska, benang, batik, pewarnaan
        $orderMap = [
            'mengolah tanah/media tanam' => 1,
            'pemeliharaan tanaman kapas' => 2,
            'pemanenan' => 3,
            'paska panen' => 4,
            'pembuatan benang' => 5,
            'membatik tulis tangan' => 6,
            'pewarnaan batik (biru)' => 7,
            'pewarnaan batik (cokelat)' => 8,
            'pewarnaan batik (warna lainnya)' => 9,
            'pewarnaan batik (putih)' => 10,
        ];

        $groupsList = collect($grouped)->map(function ($g) use ($orderMap): array {
            $key = $g['key'];
            // Choose clean display name: strip "Proses " prefix for canvas headers
            $display = preg_replace('/^Proses\s+/i', '', $g['name']);
            $display = trim($display);

            return [
                'key' => $key,
                'name' => $display !== '' ? $display : $g['name'],
                'count' => count($g['activities']),
                'sort' => $orderMap[$key] ?? 99,
                'activities' => $g['activities'],
            ];
        })->sortBy('sort')->values()->all();

        return [
            'flat' => $flat,
            'groups' => $groupsList,
        ];
    }

    private function normalizeProcessKey(string $name): string
    {
        $s = strtolower(trim($name));
        // Remove leading "proses " if present for grouping, but keep parens for warna distinction
        // Untuk Kustom kita ingin semua warna tetap terpisah, jadi keep full lowercased
        // Collapse "pembuatan benang – hingga jadi kain" variants with en-dash/em-dash
        $s = str_replace(['–', '—', '  '], ['-', '-', ' '], $s);

        return trim($s);
    }

    private function normalizeActivityKey(string $name): string
    {
        return strtolower(trim($name));
    }

    private function isTransportActivity(string $name): bool
    {
        $lower = strtolower(trim($name));

        return str_contains($lower, 'transport') || str_contains($lower, 'pengiriman sliver');
    }
}

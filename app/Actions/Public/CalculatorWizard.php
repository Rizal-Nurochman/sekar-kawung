<?php

namespace App\Actions\Public;

use App\Actions\Admin\CalculateEmissions;
use App\Models\Activity;
use App\Models\Boundary;
use Illuminate\Database\Eloquent\Collection;

class CalculatorWizard
{
    public const SESSION_KEY = 'public_calculator_wizard';

    public const CUSTOM_SENTINEL = 'custom';

    public function __construct(protected CalculateEmissions $calculator) {}

    /**
     * All boundaries in wizard order: scheme sort, then boundary sort.
     * When a scheme is selected in the current run, only that scheme's
     * boundaries are returned. Returns empty when in custom mode.
     *
     * @return Collection<int, Boundary>
     */
    public function orderedBoundaries(): Collection
    {
        if ($this->isCustomMode()) {
            return new Collection;
        }

        $query = Boundary::query()
            ->with('scheme')
            ->join('schemes', 'schemes.id', '=', 'boundaries.scheme_id')
            ->orderBy('schemes.sort_order')
            ->orderBy('schemes.id')
            ->orderBy('boundaries.sort_order')
            ->orderBy('boundaries.id')
            ->select('boundaries.*');

        $schemeId = $this->state()['scheme_id'] ?? null;

        if ($schemeId !== null) {
            $query->where('boundaries.scheme_id', $schemeId);
        }

        return $query->get();
    }

    public function isCustomMode(): bool
    {
        $raw = session()->get(self::SESSION_KEY);

        return is_array($raw) && ($raw['is_custom'] ?? false) === true;
    }

    /**
     * @return array<int, array{uid: string, activity_id: int, option_id: ?int, quantity: float, sort: int}>
     */
    public function customEntries(): array
    {
        $raw = session()->get(self::SESSION_KEY);
        $entries = $raw['custom_entries'] ?? [];

        if (! is_array($entries)) {
            return [];
        }

        return array_values(array_filter($entries, fn ($e) => is_array($e) && isset($e['activity_id'])));
    }

    /**
     * @return array<int, array{uid: string, activity_id: int, option_id: ?int, quantity: float, sort: int}>
     */
    public function customStash(): array
    {
        $raw = session()->get(self::SESSION_KEY);
        $stash = $raw['custom_stash'] ?? [];

        return is_array($stash) ? array_values($stash) : [];
    }

    public function isCustomAtReview(): bool
    {
        $raw = session()->get(self::SESSION_KEY);

        return is_array($raw) && ($raw['custom_at_review'] ?? false) === true;
    }

    public function startCustom(): void
    {
        $raw = session()->get(self::SESSION_KEY);
        $existingCustom = [];
        $stash = [];

        if (is_array($raw)) {
            $existingCustom = is_array($raw['custom_entries'] ?? null) ? $raw['custom_entries'] : [];
            $stash = is_array($raw['custom_stash'] ?? null) ? $raw['custom_stash'] : [];
            // If stash has data and live is empty, restore it
            if ($existingCustom === [] && $stash !== []) {
                $existingCustom = $stash;
                $stash = [];
            }
        }

        session()->put(self::SESSION_KEY, [
            'current' => 0,
            'entries' => [],
            'scheme_id' => null,
            'is_custom' => true,
            'custom_entries' => $existingCustom,
            'custom_stash' => $stash,
            'custom_at_review' => false,
        ]);
    }

    public function stashCustom(): void
    {
        $raw = session()->get(self::SESSION_KEY);

        if (! is_array($raw) || ($raw['is_custom'] ?? false) !== true) {
            return;
        }

        $live = is_array($raw['custom_entries'] ?? null) ? $raw['custom_entries'] : [];

        session()->put(self::SESSION_KEY, [
            'current' => 0,
            'entries' => [],
            'scheme_id' => null,
            'is_custom' => false,
            'custom_entries' => [],
            'custom_stash' => $live,
            'custom_at_review' => false,
        ]);
    }

    public function restoreCustomStash(): void
    {
        $raw = session()->get(self::SESSION_KEY);
        $stash = is_array($raw['custom_stash'] ?? null) ? $raw['custom_stash'] : [];
        $live = is_array($raw['custom_entries'] ?? null) ? $raw['custom_entries'] : [];

        $restored = $live !== [] ? $live : $stash;

        session()->put(self::SESSION_KEY, [
            'current' => 0,
            'entries' => [],
            'scheme_id' => null,
            'is_custom' => true,
            'custom_entries' => $restored,
            'custom_stash' => [],
            'custom_at_review' => false,
        ]);
    }

    /**
     * @param  array<int, array{activity_id: int|string, option_id?: int|string|null, quantity?: float|int|string|null, sort?: int, uid?: string}>  $items
     */
    public function saveCustomEntries(array $items): void
    {
        $normalized = [];
        $sort = 0;

        foreach ($items as $row) {
            if (! is_array($row) || ! isset($row['activity_id']) || $row['activity_id'] === '') {
                continue;
            }

            $uid = isset($row['uid']) && is_string($row['uid']) && $row['uid'] !== ''
                ? $row['uid']
                : 'c_'.uniqid().'_'.$sort;

            $normalized[] = [
                'uid' => $uid,
                'activity_id' => (int) $row['activity_id'],
                'option_id' => isset($row['option_id']) && $row['option_id'] !== null && $row['option_id'] !== ''
                    ? (int) $row['option_id']
                    : null,
                'quantity' => isset($row['quantity']) && $row['quantity'] !== null && $row['quantity'] !== ''
                    ? (float) $row['quantity']
                    : 0.0,
                'sort' => isset($row['sort']) ? (int) $row['sort'] : $sort,
            ];
            $sort++;
        }

        // Re-sort by sort field
        usort($normalized, fn ($a, $b) => $a['sort'] <=> $b['sort']);

        $raw = session()->get(self::SESSION_KEY) ?? [];
        $raw['custom_entries'] = $normalized;
        // Ensure custom flags persist
        $raw['is_custom'] = true;
        $raw['current'] = $raw['current'] ?? 0;
        $raw['entries'] = $raw['entries'] ?? [];
        $raw['custom_stash'] = $raw['custom_stash'] ?? [];
        $raw['custom_at_review'] = $raw['custom_at_review'] ?? false;

        session()->put(self::SESSION_KEY, $raw);
    }

    public function setCustomAtReview(bool $atReview): void
    {
        $raw = session()->get(self::SESSION_KEY);

        if (! is_array($raw)) {
            return;
        }

        $raw['custom_at_review'] = $atReview;
        session()->put(self::SESSION_KEY, $raw);
    }

    /**
     * Load one boundary with its full inventory, ordered.
     */
    public function boundaryWithInventory(Boundary $boundary): Boundary
    {
        return Boundary::query()
            ->with([
                'scheme',
                'processes' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
                'processes.activities' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
                'processes.activities.activityUnit',
                'processes.activities.emissionFactor.source',
                'processes.activities.options' => fn ($query) => $query->orderBy('options.id'),
                'processes.activities.options.activityUnit',
                'processes.activities.options.emissionFactor.source',
            ])
            ->findOrFail($boundary->getKey());
    }

    /**
     * @return array{current: int, entries: array<string, array{option_id: ?int, quantity: float}>, scheme_id: ?int, is_custom: bool, custom_entries: array, custom_stash: array, custom_at_review: bool}|null
     */
    public function state(): ?array
    {
        $state = session()->get(self::SESSION_KEY);

        if (! is_array($state) || ! isset($state['current'], $state['entries'])) {
            return null;
        }

        return [
            'current' => (int) $state['current'],
            'entries' => is_array($state['entries']) ? $state['entries'] : [],
            'scheme_id' => isset($state['scheme_id']) ? (int) $state['scheme_id'] : null,
            'is_custom' => (bool) ($state['is_custom'] ?? false),
            'custom_entries' => is_array($state['custom_entries'] ?? null) ? $state['custom_entries'] : [],
            'custom_stash' => is_array($state['custom_stash'] ?? null) ? $state['custom_stash'] : [],
            'custom_at_review' => (bool) ($state['custom_at_review'] ?? false),
        ];
    }

    public function start(?int $schemeId = null): void
    {
        $raw = session()->get(self::SESSION_KEY);
        $customEntries = [];
        $customStash = [];

        if (is_array($raw)) {
            $customStash = is_array($raw['custom_stash'] ?? null) ? $raw['custom_stash'] : [];
            $customEntries = is_array($raw['custom_entries'] ?? null) ? $raw['custom_entries'] : [];
        }

        // When leaving custom for official, stash custom live entries
        if ($this->isCustomMode()) {
            $customStash = $customEntries;
            $customEntries = [];
        }

        session()->put(self::SESSION_KEY, [
            'current' => 0,
            'entries' => [],
            'scheme_id' => $schemeId,
            'is_custom' => false,
            'custom_entries' => $customEntries,
            'custom_stash' => $customStash,
            'custom_at_review' => false,
        ]);
    }

    public function reset(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @param  array<int, array{activity_id: int|string, option_id?: int|string|null, quantity?: float|int|string|null}>  $items
     */
    public function saveStep(Boundary $boundary, array $items): void
    {
        $state = $this->state() ?? ['current' => 0, 'entries' => [], 'scheme_id' => null];
        $entries = $state['entries'];

        foreach ($items as $row) {
            if (! is_array($row) || ! isset($row['activity_id']) || $row['activity_id'] === '') {
                continue;
            }

            $activityId = (string) (int) $row['activity_id'];
            $optionId = isset($row['option_id']) && $row['option_id'] !== null && $row['option_id'] !== ''
                ? (int) $row['option_id']
                : null;
            $quantity = isset($row['quantity']) && $row['quantity'] !== null && $row['quantity'] !== ''
                ? (float) $row['quantity']
                : 0.0;

            $entries[$activityId] = [
                'option_id' => $optionId,
                'quantity' => $quantity,
            ];
        }

        $state['entries'] = $entries;
        session()->put(self::SESSION_KEY, $state);
    }

    public function moveTo(int $index, int $totalSteps): void
    {
        $state = $this->state() ?? ['current' => 0, 'entries' => [], 'scheme_id' => null];
        $state['current'] = max(0, min($index, $totalSteps));
        session()->put(self::SESSION_KEY, $state);
    }

    /**
     * Flat review data for custom entries.
     *
     * @return array{items: \Illuminate\Support\Collection, total: float, sources: \Illuminate\Support\Collection, filled: int, count: int, hotspot: ?array}
     */
    public function customReviewData(): array
    {
        $entries = $this->customEntries();

        if ($entries === []) {
            return [
                'items' => collect(),
                'total' => 0.0,
                'sources' => collect(),
                'filled' => 0,
                'count' => 0,
                'hotspot' => null,
            ];
        }

        $activityIds = collect($entries)->pluck('activity_id')->unique()->values()->all();
        $optionIds = collect($entries)->pluck('option_id')->filter(fn ($v) => $v !== null)->unique()->values()->all();

        $activities = Activity::query()
            ->with([
                'activityUnit',
                'emissionFactor.source',
                'process',
                'options' => fn ($q) => $q->orderBy('options.id'),
                'options.activityUnit',
                'options.emissionFactor.source',
            ])
            ->whereIn('id', $activityIds)
            ->get()
            ->keyBy('id');

        $calcInput = array_map(fn ($e) => [
            'activity_id' => $e['activity_id'],
            'option_id' => $e['option_id'],
            'quantity' => $e['quantity'],
        ], $entries);

        $calculation = $this->calculator->handle(['items' => $calcInput]);

        // Map calc result by position (allow duplicates, so preserve order)
        $calcResults = $calculation['items'] ?? [];
        $calcTotal = (float) ($calculation['total'] ?? 0);

        $enriched = collect();
        $sources = collect();

        foreach ($entries as $idx => $row) {
            $calcRow = $calcResults[$idx] ?? ['quantity' => $row['quantity'], 'emission_result' => 0, 'option_id' => $row['option_id'] ?? null];
            $activity = $activities->get($row['activity_id']);

            if ($activity === null) {
                continue;
            }

            $optionId = $calcRow['option_id'] ?? $row['option_id'] ?? null;
            $option = $optionId !== null ? $activity->options->firstWhere('id', (int) $optionId) : null;

            if ($option !== null) {
                $factor = (float) ($option->emissionFactor?->ef_value ?? 0);
                $unit = $option->activityUnit?->unit_name ?? $activity->activityUnit?->unit_name ?? '';
                $source = $option->emissionFactor?->source;
                $optionName = $option->description;
            } else {
                $factor = (float) ($activity->emissionFactor?->ef_value ?? 0);
                $unit = $activity->activityUnit?->unit_name ?? '';
                $source = $activity->emissionFactor?->source;
                $optionName = null;
            }

            $isHeritage = $activity->emissionFactor === null && $activity->options->isEmpty();
            $inputType = (string) ($activity->input_type ?? 'quantity');
            $isBoolean = $inputType === 'boolean';
            $qty = (float) ($calcRow['quantity'] ?? $row['quantity']);

            if ($source !== null) {
                $sources->push($source);
            }

            $enriched->push([
                'uid' => $row['uid'],
                'activity_id' => $activity->getKey(),
                'activity' => $activity->description,
                'process' => $activity->process?->description,
                'option_id' => $optionId,
                'option' => $optionName,
                'quantity' => $qty,
                'quantity_display' => $isBoolean ? ($qty > 0 ? 'Ya' : 'Tidak') : null,
                'input_type' => $inputType,
                'is_boolean' => $isBoolean,
                'unit' => $unit,
                'factor' => $factor,
                'source' => $source?->title,
                'source_link' => $source?->link_reference,
                'emission' => (float) ($calcRow['emission_result'] ?? 0),
                'is_heritage' => $isHeritage,
                'sort' => $row['sort'] ?? $idx,
            ]);
        }

        $sources = $sources->filter()->unique('id')->values();
        $filled = $enriched->where(fn ($r) => (float) $r['quantity'] > 0)->count();
        $hotspot = $enriched->sortByDesc('emission')->first();

        return [
            'items' => $enriched->sortBy('sort')->values(),
            'total' => $calcTotal,
            'sources' => $sources,
            'filled' => $filled,
            'count' => $enriched->count(),
            'hotspot' => $hotspot,
        ];
    }

    /**
     * Per-scheme totals for saved entries outside the given boundary.
     *
     * @param  array<string, array{option_id: ?int, quantity: float}>  $entries
     * @return array<int, array{id: int, name: string, total: float}>
     */
    public function baseTotals(Boundary $currentBoundary, array $entries): array
    {
        if ($this->isCustomMode()) {
            return [];
        }

        $currentActivityIds = $currentBoundary->processes
            ->flatMap(fn ($process) => $process->activities->pluck('id'))
            ->map(fn ($id): string => (string) (int) $id)
            ->all();

        $currentSet = array_flip($currentActivityIds);

        $otherItems = [];

        foreach ($entries as $activityId => $entry) {
            if (isset($currentSet[(string) $activityId])) {
                continue;
            }

            $otherItems[] = [
                'activity_id' => (int) $activityId,
                'option_id' => $entry['option_id'] ?? null,
                'quantity' => (float) ($entry['quantity'] ?? 0),
            ];
        }

        $calculation = $this->calculator->handle(['items' => $otherItems]);

        $schemeByActivity = Activity::query()
            ->with('process.boundary.scheme')
            ->whereIn('id', collect($otherItems)->pluck('activity_id')->all())
            ->get()
            ->mapWithKeys(function (Activity $activity): array {
                $scheme = $activity->process?->boundary?->scheme;

                return [(int) $activity->getKey() => $scheme === null ? null : [
                    'id' => (int) $scheme->getKey(),
                    'name' => (string) $scheme->description,
                ]];
            });

        $schemes = [];

        foreach ($calculation['items'] ?? [] as $item) {
            $scheme = $schemeByActivity->get((int) $item['activity_id']);

            if ($scheme === null) {
                continue;
            }

            $schemes[$scheme['id']] ??= [
                'id' => $scheme['id'],
                'name' => $scheme['name'],
                'total' => 0.0,
            ];

            $schemes[$scheme['id']]['total'] += (float) $item['emission_result'];
        }

        return array_values($schemes);
    }

    /**
     * Enriched review data across all boundaries.
     *
     * @param  array<string, array{option_id: ?int, quantity: float}>  $entries
     * @return array{
     *     summaries: Collection,
     *     boundaries: Collection,
     *     stages: Collection,
     *     items: Collection,
     *     scheme_totals: Collection,
     *     hotspot_by_scheme: array,
     *     filled: int,
     *     totalActivities: int,
     *     sources: Collection,
     * }
     */
    public function reviewData(): array
    {
        $ordered = $this->orderedBoundaries();
        $state = $this->state();
        $entries = $state['entries'] ?? [];

        $boundaryIds = $ordered->pluck('id')->all();

        $inventory = Boundary::query()
            ->with([
                'scheme',
                'processes' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
                'processes.activities' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
                'processes.activities.activityUnit',
                'processes.activities.emissionFactor.source',
                'processes.activities.options' => fn ($query) => $query->orderBy('options.id'),
                'processes.activities.options.activityUnit',
                'processes.activities.options.emissionFactor.source',
            ])
            ->whereIn('id', $boundaryIds)
            ->get()
            ->sortBy([
                fn ($a, $b): int => [$a->scheme->sort_order, $a->scheme->id, $a->sort_order, $a->id] <=> [$b->scheme->sort_order, $b->scheme->id, $b->sort_order, $b->id],
            ])
            ->values();

        $allItems = [];
        foreach ($inventory as $boundary) {
            foreach ($boundary->processes as $process) {
                foreach ($process->activities as $activity) {
                    $key = (string) $activity->getKey();
                    $saved = $entries[$key] ?? ['option_id' => null, 'quantity' => 0.0];
                    $optionId = $saved['option_id'] ?? null;
                    $quantity = (float) ($saved['quantity'] ?? 0);

                    $option = $optionId !== null
                        ? $activity->options->firstWhere('id', (int) $optionId)
                        : null;

                    if ($option !== null) {
                        $factor = (float) ($option->emissionFactor?->ef_value ?? 0);
                        $unit = $option->activityUnit?->unit_name ?? $activity->activityUnit?->unit_name ?? '';
                        $source = $option->emissionFactor?->source;
                    } else {
                        $factor = (float) ($activity->emissionFactor?->ef_value ?? 0);
                        $unit = $activity->activityUnit?->unit_name ?? '';
                        $source = $activity->emissionFactor?->source;
                        $optionId = null;
                    }

                    $allItems[] = [
                        'activity_id' => $activity->getKey(),
                        'option_id' => $optionId,
                        'quantity' => $quantity,
                        'emission_result' => $quantity * $factor,
                    ];
                }
            }
        }

        $calculation = $this->calculator->handle(['items' => $allItems]);
        $calculatedById = collect($calculation['items'] ?? [])->keyBy('activity_id');

        $enriched = collect();
        $stages = collect();

        foreach ($inventory as $boundary) {
            $boundaryTotal = 0.0;
            $boundaryFilled = 0;
            $boundaryCount = 0;

            foreach ($boundary->processes as $process) {
                $stageTotal = 0.0;
                $stageCount = 0;

                foreach ($process->activities as $activity) {
                    $calc = $calculatedById->get($activity->getKey());
                    $quantity = (float) ($calc['quantity'] ?? 0);
                    $emission = (float) ($calc['emission_result'] ?? 0);
                    $optionId = $calc['option_id'] ?? null;

                    $option = $optionId !== null
                        ? $activity->options->firstWhere('id', (int) $optionId)
                        : null;

                    if ($option !== null) {
                        $factor = (float) ($option->emissionFactor?->ef_value ?? 0);
                        $unit = $option->activityUnit?->unit_name ?? $activity->activityUnit?->unit_name ?? '';
                        $source = $option->emissionFactor?->source;
                        $optionName = $option->description;
                    } else {
                        $factor = (float) ($activity->emissionFactor?->ef_value ?? 0);
                        $unit = $activity->activityUnit?->unit_name ?? '';
                        $source = $activity->emissionFactor?->source;
                        $optionName = null;
                    }

                    $isHeritage = $activity->emissionFactor === null && $activity->options->isEmpty();
                    $inputType = (string) ($activity->input_type ?? 'quantity');
                    $isBoolean = $inputType === 'boolean';

                    $enriched->push([
                        'activity_id' => $activity->getKey(),
                        'activity' => $activity->description,
                        'process' => $process->description,
                        'boundary' => $boundary->description,
                        'scheme' => $boundary->scheme?->description,
                        'option' => $optionName,
                        'quantity' => $quantity,
                        'quantity_display' => $isBoolean ? ((float) $quantity > 0 ? 'Ya' : 'Tidak') : null,
                        'input_type' => $inputType,
                        'is_boolean' => $isBoolean,
                        'unit' => $unit,
                        'factor' => $factor,
                        'source' => $source?->title,
                        'source_link' => $source?->link_reference,
                        'emission' => $emission,
                        'is_heritage' => $isHeritage,
                    ]);

                    $stageTotal += $emission;
                    $stageCount++;
                    $boundaryTotal += $emission;
                    $boundaryCount++;

                    if ($quantity > 0) {
                        $boundaryFilled++;
                    }
                }

                $stages->push([
                    'boundary' => $boundary->description,
                    'scheme' => $boundary->scheme?->description,
                    'name' => $process->description,
                    'total' => $stageTotal,
                    'count' => $stageCount,
                ]);
            }
        }

        $total = (float) ($calculation['total'] ?? 0);
        $filled = $enriched->where(fn ($row): bool => (float) $row['quantity'] > 0)->count();

        $boundarySummaries = $inventory->map(function (Boundary $boundary) use ($enriched): array {
            $rows = $enriched->where(fn ($row): bool => $row['boundary'] === $boundary->description);
            $boundaryTotal = (float) $rows->sum('emission');

            return [
                'id' => $boundary->getKey(),
                'scheme' => $boundary->scheme?->description,
                'description' => $boundary->description,
                'total' => $boundaryTotal,
                'count' => $rows->count(),
                'filled' => $rows->where(fn ($row): bool => (float) $row['quantity'] > 0)->count(),
            ];
        })->values();

        // Per-boundary cumulative scheme subtotals: within one scheme,
        // boundary 2 includes boundary 1 (PRD progressive Cradle-to-Gate).
        $cumulativeByScheme = [];
        $boundarySections = $inventory->map(function (Boundary $boundary) use ($enriched, $stages, $total, &$cumulativeByScheme): array {
            $rows = $enriched->where(fn ($row): bool => $row['boundary'] === $boundary->description);
            $boundaryTotal = (float) $rows->sum('emission');
            $schemeKey = $boundary->scheme?->description ?? 'Tanpa skema';
            $cumulativeByScheme[$schemeKey] = ($cumulativeByScheme[$schemeKey] ?? 0.0) + $boundaryTotal;

            return [
                'id' => $boundary->getKey(),
                'scheme' => $boundary->scheme?->description,
                'description' => $boundary->description,
                'total' => $boundaryTotal,
                'cumulative' => (float) $cumulativeByScheme[$schemeKey],
                'share' => $total > 0 ? $boundaryTotal / $total * 100 : 0.0,
                'count' => $rows->count(),
                'filled' => $rows->where(fn ($row): bool => (float) $row['quantity'] > 0)->count(),
                'stages' => $stages->where(fn ($stage): bool => $stage['boundary'] === $boundary->description)->values(),
                'items' => $rows->values(),
            ];
        })->values();

        // Per-scheme totals
        $schemeTotals = $enriched->groupBy('scheme')->map(function ($rows, $schemeName) {
            return [
                'name' => $schemeName,
                'total' => (float) $rows->sum('emission'),
                'filled' => $rows->where(fn ($row): bool => (float) $row['quantity'] > 0)->count(),
                'count' => $rows->count(),
            ];
        })->values();

        // Per-scheme hotspots
        $hotspotByScheme = $enriched->groupBy('scheme')->map(function ($rows): ?array {
            return $rows->sortByDesc('emission')->first();
        })->toArray();

        $sources = $inventory
            ->flatMap(fn (Boundary $boundary) => $boundary->processes)
            ->flatMap(fn ($process) => $process->activities)
            ->flatMap(function ($activity) use ($entries): array {
                $key = (string) $activity->getKey();
                $optionId = $entries[$key]['option_id'] ?? null;
                $option = $optionId !== null
                    ? $activity->options->firstWhere('id', (int) $optionId)
                    : null;

                if ($option !== null) {
                    return [$option->emissionFactor?->source];
                }

                return [$activity->emissionFactor?->source];
            })
            ->filter()
            ->unique('id')
            ->values();

        return [
            'summaries' => $boundarySummaries,
            'boundaries' => $boundarySections,
            'stages' => $stages,
            'items' => $enriched,
            'scheme_totals' => $schemeTotals,
            'hotspot_by_scheme' => $hotspotByScheme,
            'filled' => $filled,
            'totalActivities' => $enriched->count(),
            'sources' => $sources,
        ];
    }
}

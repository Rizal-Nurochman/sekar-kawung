<?php

namespace App\Actions\Pdf;

use App\Models\Boundary;
use App\Models\SustainabilityReport;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BuildReportPdfData
{
    /**
     * @param  array<string, mixed>  $review  shape from CalculatorWizard::reviewData()
     * @return array<string, mixed>
     */
    public static function fromPublicReview(array $review, bool $isCustom = false, ?string $title = null): array
    {
        $boundaries = $review['boundaries'] ?? collect();
        $schemeTotals = $review['scheme_totals'] ?? collect();
        $sources = $review['sources'] ?? collect();
        $hotspotByScheme = $review['hotspot_by_scheme'] ?? null;

        $boundaries = $boundaries instanceof Collection ? $boundaries : collect($boundaries);
        $schemeTotals = $schemeTotals instanceof Collection ? $schemeTotals : collect($schemeTotals);
        $sources = $sources instanceof Collection ? $sources : collect($sources);

        $totalEmission = (float) $schemeTotals->sum('total');
        $schemeSummary = $schemeTotals->pluck('name')->filter()->implode(', ');
        $now = Carbon::now();

        return [
            'title' => $title ?? 'Laporan Jejak Karbon Produk',
            'meta' => [
                'date' => $now->translatedFormat('j F Y'),
                'scheme_summary' => $schemeSummary !== '' ? $schemeSummary : 'Semua Skema',
                'scope_count' => $boundaries->count(),
                'generated_at' => $now,
                'generated_at_wib' => $now->timezone('Asia/Jakarta')->translatedFormat('j F Y, H:i').' WIB',
            ],
            'scheme_totals' => $schemeTotals,
            'boundaries' => $boundaries,
            'sources' => $sources,
            'hotspot_by_scheme' => $hotspotByScheme,
            'total_emission' => $totalEmission,
            'is_custom' => $isCustom,
        ];
    }

    /**
     * @param  array<string, mixed>  $review  shape from CalculatorWizard::customReviewData()
     * @return array<string, mixed>
     */
    public static function fromCustomReview(array $review): array
    {
        /** @var Collection<int, array> $items */
        $items = $review['items'] ?? collect();
        $items = $items instanceof Collection ? $items : collect($items);
        $total = (float) ($review['total'] ?? 0);
        $sources = $review['sources'] ?? collect();
        $sources = $sources instanceof Collection ? $sources : collect($sources);
        $hotspot = $review['hotspot'] ?? null;

        // Group into synthetic stages by process name
        $stages = $items
            ->groupBy(fn (array $row) => $row['process'] ?? 'Lainnya')
            ->map(fn (Collection $rows, string $process) => [
                'name' => $process,
                'total' => (float) $rows->sum('emission'),
                'count' => $rows->count(),
            ])
            ->values();

        $boundary = [
            'id' => 0,
            'scheme_id' => null,
            'scheme' => 'Kustom',
            'description' => 'Aktivitas Kustom',
            'total' => $total,
            'cumulative' => $total,
            'share' => 100.0,
            'count' => $items->count(),
            'filled' => $items->where(fn ($r) => (float) ($r['quantity'] ?? 0) > 0)->count(),
            'stages' => $stages,
            'items' => $items,
        ];

        $schemeTotals = collect([
            [
                'name' => 'Kustom',
                'total' => $total,
                'filled' => $items->where(fn ($r) => (float) ($r['quantity'] ?? 0) > 0)->count(),
                'count' => $items->count(),
            ],
        ]);

        $now = Carbon::now();

        return [
            'title' => 'Laporan Jejak Karbon Produk — Kustom',
            'meta' => [
                'date' => $now->translatedFormat('j F Y'),
                'scheme_summary' => 'Kustom',
                'scope_count' => 1,
                'generated_at' => $now,
                'generated_at_wib' => $now->timezone('Asia/Jakarta')->translatedFormat('j F Y, H:i').' WIB',
            ],
            'scheme_totals' => $schemeTotals,
            'boundaries' => collect([$boundary]),
            'sources' => $sources,
            'hotspot_by_scheme' => $hotspot ? ['Kustom' => $hotspot] : null,
            'total_emission' => $total,
            'is_custom' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function fromPersisted(SustainabilityReport $report): array
    {
        $report->loadMissing([
            'scheme',
            'boundary',
            'items.activity.process.boundary.scheme',
            'items.activity.activityUnit',
            'items.activity.emissionFactor.source',
            'items.option.activityUnit',
            'items.option.emissionFactor.source',
        ]);

        $orderedBoundaries = Boundary::query()
            ->with('scheme')
            ->join('schemes', 'schemes.id', '=', 'boundaries.scheme_id')
            ->orderBy('schemes.sort_order')
            ->orderBy('schemes.id')
            ->orderBy('boundaries.sort_order')
            ->orderBy('boundaries.id')
            ->select('boundaries.*')
            ->get();

        // Group items by boundary for filtering
        $boundarySections = $orderedBoundaries->map(function (Boundary $boundary) use ($report): array {
            $rows = $report->items
                ->filter(fn ($item) => (int) ($item->activity?->process?->boundary_id) === (int) $boundary->getKey())
                ->values();

            // Skip boundaries with no items — but keep shape for consistency
            $boundaryTotal = (float) $rows->sum(fn ($item) => (float) $item->emission_result);

            $stages = $rows
                ->groupBy(fn ($item) => $item->activity?->process?->getKey() ?? 'other')
                ->sortBy(fn ($items): array => [
                    $items->first()->activity?->process?->sort_order ?? PHP_INT_MAX,
                    $items->first()->activity?->process?->getKey() ?? PHP_INT_MAX,
                ])
                ->map(fn ($items) => [
                    'name' => $items->first()->activity?->process?->description ?? 'Tahap lain',
                    'total' => (float) $items->sum(fn ($item) => (float) $item->emission_result),
                    'count' => $items->count(),
                ])
                ->values();

            // Normalize items to same shape as wizard's enriched rows
            $normalizedItems = $rows->map(function ($item) {
                $factor = $item->option?->emissionFactor?->ef_value ?? $item->activity?->emissionFactor?->ef_value ?? 0;
                $unit = $item->option?->activityUnit?->unit_name ?? $item->activity?->activityUnit?->unit_name ?? '';
                $source = $item->option?->emissionFactor?->source ?? $item->activity?->emissionFactor?->source;
                $isHeritage = $item->activity?->emissionFactor === null && ($item->activity?->options->isEmpty() ?? true);

                return [
                    'activity_id' => $item->activity_id,
                    'activity' => $item->activity?->description ?? 'Aktivitas #'.$item->activity_id,
                    'process' => $item->activity?->process?->description,
                    'boundary' => $item->activity?->process?->boundary?->description,
                    'scheme' => $item->activity?->process?->boundary?->scheme?->description,
                    'option' => $item->option?->description,
                    'quantity' => (float) $item->quantity,
                    'unit' => $unit,
                    'factor' => (float) $factor,
                    'source' => $source?->title,
                    'source_link' => $source?->link_reference,
                    'emission' => (float) $item->emission_result,
                    'is_heritage' => $isHeritage,
                ];
            })->values();

            return [
                'id' => $boundary->getKey(),
                'scheme_id' => $boundary->scheme_id,
                'scheme' => $boundary->scheme?->description,
                'description' => $boundary->description,
                'total' => $boundaryTotal,
                'count' => $rows->count(),
                'filled' => $rows->where(fn ($item): bool => (float) $item->quantity > 0)->count(),
                'stages' => $stages,
                'items' => $normalizedItems,
            ];
        })
        // Only include boundaries that actually have items for clean PDF
            ->filter(fn (array $b) => $b['count'] > 0)
            ->values();

        // If all empty (edge), keep at least one for meta
        if ($boundarySections->isEmpty()) {
            $boundarySections = $orderedBoundaries->take(1)->map(fn (Boundary $boundary) => [
                'id' => $boundary->getKey(),
                'scheme_id' => $boundary->scheme_id,
                'scheme' => $boundary->scheme?->description,
                'description' => $boundary->description,
                'total' => 0.0,
                'count' => 0,
                'filled' => 0,
                'stages' => collect(),
                'items' => collect(),
            ])->values();
        }

        $total = (float) $boundarySections->sum('total');
        $cumulativeByScheme = [];
        $boundarySections = $boundarySections->map(function (array $b) use ($total, &$cumulativeByScheme): array {
            $schemeKey = $b['scheme'] ?? 'Tanpa skema';
            $cumulativeByScheme[$schemeKey] = ($cumulativeByScheme[$schemeKey] ?? 0.0) + (float) $b['total'];
            $b['cumulative'] = (float) $cumulativeByScheme[$schemeKey];
            $b['share'] = $total > 0 ? (float) $b['total'] / $total * 100 : 0.0;

            return $b;
        });

        $schemeTotals = $boundarySections
            ->groupBy('scheme')
            ->map(function (Collection $boundaries, ?string $schemeName) {
                return [
                    'name' => $schemeName ?? 'Tanpa skema',
                    'total' => (float) $boundaries->sum('total'),
                    'filled' => (int) $boundaries->sum('filled'),
                    'count' => (int) $boundaries->sum('count'),
                ];
            })
            ->values();

        $sources = $report->items
            ->map(fn ($item) => $item->activity?->emissionFactor?->source ?? $item->option?->emissionFactor?->source)
            ->filter()
            ->unique('id')
            ->values();

        $now = Carbon::now();

        return [
            'title' => $report->title ?: 'Laporan Jejak Karbon Produk',
            'meta' => [
                'date' => $now->translatedFormat('j F Y'),
                'scheme_summary' => $report->scheme?->description ?? $schemeTotals->pluck('name')->implode(', ') ?: 'Laporan',
                'scope_count' => $boundarySections->count(),
                'generated_at' => $now,
                'generated_at_wib' => $now->timezone('Asia/Jakarta')->translatedFormat('j F Y, H:i').' WIB',
                'report_id' => $report->getKey(),
            ],
            'scheme_totals' => $schemeTotals,
            'boundaries' => $boundarySections,
            'sources' => $sources,
            'hotspot_by_scheme' => null,
            'total_emission' => $total,
            'is_custom' => false,
        ];
    }
}

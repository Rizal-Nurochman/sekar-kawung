<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Boundary;
use App\Models\SustainabilityReport;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $storedBoundaries = Boundary::query()
            ->with([
                'processes' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            ])
            ->join('schemes', 'schemes.id', '=', 'boundaries.scheme_id')
            ->orderBy('schemes.sort_order')
            ->orderBy('schemes.id')
            ->orderBy('boundaries.sort_order')
            ->orderBy('boundaries.id')
            ->select('boundaries.*')
            ->get();

        $activeReport = SustainabilityReport::query()
            ->with('items.activity.process')
            ->where('is_active', true)
            ->latest('id')
            ->first();
        $itemsByBoundary = $activeReport?->items->groupBy(fn ($item) => $item->reportBoundaryId()) ?? collect();

        $cards = $storedBoundaries->map(function (Boundary $boundary, int $index) use ($itemsByBoundary): array {
            $items = $itemsByBoundary->get($boundary->id, collect());
            $emission = (float) $items->sum('emission_result');
            $filled = $items->filter(fn ($item) => (float) $item->quantity > 0);
            $hasEmissionData = $emission !== 0.0
                || ($filled->isNotEmpty() && $filled->every(fn ($item) => $item->emission_quantified === true));

            return [
                'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $boundary->description,
                'summary' => $boundary->about_summary,
                'activities' => $boundary->processes->pluck('description')->all(),
                'image_url' => $boundary->imageUrl(),
                'emission' => $emission,
                'has_emission_data' => $hasEmissionData,
            ];
        })->all();

        return view('landing.about', [
            'boundaries' => $cards,
        ]);
    }
}

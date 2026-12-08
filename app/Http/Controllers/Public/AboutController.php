<?php

namespace App\Http\Controllers\Public;

use App\Actions\Pdf\BuildReportPdfData;
use App\Http\Controllers\Controller;
use App\Models\Boundary;
use App\Models\SustainabilityReport;
use App\Support\Number;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(Request $request): View|Response
    {
        $activeReport = SustainabilityReport::query()
            ->with('items.activity.process')
            ->where('is_active', true)
            ->latest('id')
            ->first();

        if ($request->filled('pdf')) {
            return $this->downloadScopePdf($activeReport, (int) $request->query('pdf'));
        }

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

        $itemsByBoundary = $activeReport?->items->groupBy(fn ($item) => $item->reportBoundaryId()) ?? collect();

        $reportSections = $activeReport === null
            ? collect()
            : BuildReportPdfData::fromPersisted($activeReport)['boundaries']->keyBy('id');

        $cards = $storedBoundaries->map(function (Boundary $boundary, int $index) use ($itemsByBoundary, $reportSections): array {
            $items = $itemsByBoundary->get($boundary->id, collect());
            $emission = (float) $items->sum('emission_result');
            $filled = $items->filter(fn ($item) => (float) $item->quantity > 0);
            $hasEmissionData = $emission !== 0.0
                || ($filled->isNotEmpty() && $filled->every(fn ($item) => $item->emission_quantified === true));

            $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $section = $reportSections->get((int) $boundary->getKey());

            if ($section !== null && (int) ($section['count'] ?? 0) === 0) {
                $section = null;
            }

            return [
                'id' => (int) $boundary->getKey(),
                'number' => $number,
                'title' => $boundary->description,
                'summary' => $boundary->about_summary,
                'activities' => $boundary->processes->pluck('description')->all(),
                'image_url' => $boundary->imageUrl(),
                'emission' => $emission,
                'has_emission_data' => $hasEmissionData,
                'report' => $section === null
                    ? null
                    : $this->scopeReport($section, $number, $boundary->description),
            ];
        })->all();

        $reportModalData = collect($cards)
            ->filter(fn (array $card): bool => $card['report'] !== null)
            ->mapWithKeys(fn (array $card): array => [$card['report']['boundary_id'] => $card['report']])
            ->all();

        return view('landing.about', [
            'boundaries' => $cards,
            'reportModalData' => $reportModalData,
        ]);
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function scopeReport(
        array $section,
        string $number,
        string $title,
    ): array {
        $stages = collect($section['stages'] ?? [])->map(fn (array $stage): array => [
            'name' => (string) ($stage['name'] ?? ''),
            'count' => (int) ($stage['count'] ?? 0),
            'total_display' => Number::emissionId($stage['total'] ?? 0),
        ])->values()->all();

        $items = collect($section['items'] ?? [])->map(function (array $row): array {
            $isBoolean = (bool) ($row['is_boolean'] ?? false);
            $quantity = (float) ($row['quantity'] ?? 0);
            $unit = (string) ($row['unit'] ?? '');

            return [
                'activity' => (string) ($row['activity'] ?? ''),
                'process' => filled($row['process'] ?? null) ? (string) $row['process'] : null,
                'option' => filled($row['option'] ?? null) ? (string) $row['option'] : null,
                'quantity_display' => $isBoolean
                    ? ($quantity > 0 ? 'Ya' : 'Tidak')
                    : trim(Number::quantity($quantity).' '.$unit),
                'factor_display' => Number::emissionId($row['factor'] ?? 0),
                'emission_display' => Number::emissionId($row['emission'] ?? 0),
                'source' => filled($row['source'] ?? null) ? (string) $row['source'] : null,
                'is_heritage' => (bool) ($row['is_heritage'] ?? false),
            ];
        })->values()->all();

        $sources = collect($section['items'] ?? [])
            ->filter(fn (array $row): bool => filled($row['source'] ?? null))
            ->map(fn (array $row): array => [
                'title' => (string) $row['source'],
                'link' => filled($row['source_link'] ?? null) ? (string) $row['source_link'] : null,
            ])
            ->unique('title')
            ->values()
            ->all();

        return [
            'boundary_id' => (int) $section['id'],
            'number' => $number,
            'title' => $title,
            'scheme' => filled($section['scheme'] ?? null) ? (string) $section['scheme'] : null,
            'total_display' => Number::emissionId($section['total'] ?? 0),
            'count' => (int) ($section['count'] ?? 0),
            'stages' => $stages,
            'items' => $items,
            'sources' => $sources,
            'pdf_url' => route('about', ['pdf' => (int) $section['id']]),
        ];
    }

    private function downloadScopePdf(?SustainabilityReport $report, int $boundaryId): Response
    {
        abort_if($report === null, 404);

        $data = BuildReportPdfData::fromPersistedBoundary($report, $boundaryId);

        abort_if($data === null, 404);

        $section = $data['boundaries']->first();

        $filename = 'sekar-kawung-pcf-'
            .(Str::slug((string) ($section['description'] ?? '')) ?: 'ruang-lingkup')
            .'-'.now()->format('Ymd-His').'.pdf';

        return Pdf::loadView('pdf.report', ['data' => $data])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true)
            ->download($filename);
    }
}

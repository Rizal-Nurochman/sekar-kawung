<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Boundary;
use App\Models\SustainabilityReport;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Default copy for the original production boundaries.
     */
    private const array BOUNDARIES = [
        'gedog' => [
            'number' => '01',
            'title' => 'Kain Gedog Tuban',
            'scope' => 'Dari Biji Kapas hingga Kain',
            'summary' => 'Budidaya kapas dan pengolahan manual hingga menjadi kain Gedog tenun tangan.',
            'activities' => [
                'Persiapan tanah dan media tanam',
                'Perawatan tanaman kapas',
                'Panen, penjemuran, dan penyimpanan alami',
                'Pemisahan biji dan penguraian serat secara manual setelah panen',
                'Pemintalan dan pertenunan tangan',
            ],
        ],
        'gedog-batik' => [
            'number' => '02',
            'title' => 'Kain Batik Gedog Tuban',
            'scope' => 'Dari Kain hingga Kain Batik',
            'summary' => 'Batik tulis dan kegiatan pewarnaan yang tercantum untuk kain Gedog Tuban.',
            'activities' => [
                'Batik tulis: malam, penerangan, dan gas kompor',
                'Pewarnaan batik biru: transportasi ke Temanggung, gas perebusan, pasta Strobilanthes cussia, dan penjemuran',
                'Pewarnaan batik cokelat: serbuk gergaji mahoni, kayu bakar, dan penjemuran',
                'Warna batik lainnya: transportasi ke DIY, bahan tanaman, kayu bakar, dan penjemuran',
            ],
        ],
        'pisano' => [
            'number' => '03',
            'title' => 'Kain Tenun Pisano (ATBM)',
            'scope' => 'Dari Biji Kapas hingga Kain',
            'summary' => 'Budidaya kapas, persiapan benang berbantuan mesin, dan pertenunan tangan ATBM, termasuk tahap transportasi yang tercantum.',
            'activities' => [
                'Persiapan tanah dan media tanam',
                'Perawatan tanaman kapas',
                'Panen, penjemuran, dan penyimpanan alami',
                'Transportasi pascapanen, pemisahan biji dengan mesin, dan penguraian serat dengan listrik',
                'Produksi benang menjadi kain: transportasi sliver, pemintalan pabrik, pertenunan ATBM di Karangasem, Klaten, dan transportasi kembali ke Yogya',
            ],
        ],
        'pisano-batik' => [
            'number' => '04',
            'title' => 'Kain Batik Tenun Pisano (ATBM)',
            'scope' => 'Dari Kain hingga Kain Batik',
            'summary' => 'Batik tulis dan tahap pewarnaan biru serta putih yang tercantum untuk kain ATBM Pisano.',
            'activities' => [
                'Batik tulis: transportasi ke Tancep/DIY, malam, penerangan, dan gas kompor',
                'Pewarnaan batik biru: transportasi ke Temanggung, gas perebusan, pasta Strobilanthes cussia, dan penjemuran',
                'Pewarnaan batik putih: transportasi ke DIY, daun, kulit kayu, akar atau bunga, kayu bakar, dan penjemuran',
            ],
        ],
    ];

    public function __invoke(): View
    {
        $storedBoundaries = Boundary::query()
            ->with('processes')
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
            $defaults = self::BOUNDARIES[$boundary->about_profile] ?? [];
            $items = $itemsByBoundary->get($boundary->id, collect());
            $emission = (float) $items->sum('emission_result');
            $filled = $items->filter(fn ($item) => (float) $item->quantity > 0);
            $hasEmissionData = $emission !== 0.0
                || ($filled->isNotEmpty() && $filled->every(fn ($item) => $item->emission_quantified === true));

            return [
                'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $boundary->about_title ?? $defaults['title'] ?? $boundary->description,
                'scope' => $boundary->about_scope ?? $defaults['scope'] ?? null,
                'summary' => $boundary->about_summary ?? $defaults['summary'] ?? null,
                'activities' => $defaults['activities'] ?? $boundary->processes->pluck('description')->all(),
                'image_url' => $boundary->imageUrl(),
                'emission' => $emission,
                'has_emission_data' => $hasEmissionData,
            ];
        })->all();

        if ($cards === []) {
            $cards = array_values(self::BOUNDARIES);
        }

        return view('landing.about', [
            'boundaries' => $cards,
        ]);
    }
}

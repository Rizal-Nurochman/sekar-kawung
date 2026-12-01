<?php

namespace App\Http\Controllers\Public;

use App\Actions\Pdf\BuildReportPdfData;
use App\Actions\Public\CalculatorWizard;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class ReportPdfController extends Controller
{
    public function __invoke(CalculatorWizard $wizard): RedirectResponse|Response
    {
        // Custom mode branch
        if ($wizard->isCustomMode()) {
            if (! $wizard->isCustomAtReview()) {
                return redirect()->route('calculator')->with('status', 'Selesaikan ulasan terlebih dahulu.');
            }

            $review = $wizard->customReviewData();
            $data = BuildReportPdfData::fromCustomReview($review);

            $filename = 'sekar-kawung-pcf-kustom-'.now()->format('Ymd-His').'.pdf';

            $pdf = Pdf::loadView('pdf.report', ['data' => $data])
                ->setPaper('a4', 'portrait')
                ->setOption('isRemoteEnabled', true);

            return $pdf->download($filename);
        }

        $state = $wizard->state();
        $ordered = $wizard->orderedBoundaries();
        $totalSteps = $ordered->count();

        if ($state === null || $totalSteps === 0 || (int) $state['current'] < $totalSteps) {
            return redirect()->route('calculator')->with('status', 'Selesaikan ulasan terlebih dahulu.');
        }

        $review = $wizard->reviewData();
        $data = BuildReportPdfData::fromPublicReview($review, false);

        $filename = 'sekar-kawung-pcf-'.now()->format('Ymd-His').'.pdf';

        $pdf = Pdf::loadView('pdf.report', ['data' => $data])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true);

        return $pdf->download($filename);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Pdf\BuildReportPdfData;
use App\Http\Controllers\Controller;
use App\Models\SustainabilityReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ReportPdfController extends Controller
{
    public function __invoke(SustainabilityReport $report): Response
    {
        $data = BuildReportPdfData::fromPersisted($report);

        $base = Str::slug($report->title ?: 'laporan').'-'.now()->format('Ymd');
        $filename = 'pcf-'.$base.'.pdf';

        $pdf = Pdf::loadView('pdf.report', ['data' => $data])
            ->setPaper('a4', 'portrait')
            ->setOption('isRemoteEnabled', true);

        return $pdf->download($filename);
    }
}

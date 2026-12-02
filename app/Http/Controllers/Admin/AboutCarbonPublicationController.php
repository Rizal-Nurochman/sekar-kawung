<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutCarbonPublication;
use App\Models\Boundary;
use App\Models\SustainabilityReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AboutCarbonPublicationController extends Controller
{
    public function update(Request $request, SustainabilityReport $report, Boundary $boundary): RedirectResponse
    {
        $response = $this->backToScope($report, $boundary);
        $input = $request->only(['basis', 'reviewed']);
        $validator = Validator::make($input, [
            'basis' => ['required', 'string', 'max:255'],
            'reviewed' => ['accepted'],
        ], [
            'basis.required' => 'Isi jumlah kain atau ukuran batch yang menjadi dasar perhitungan.',
            'reviewed.accepted' => 'Konfirmasi bahwa hasil sudah ditinjau.',
        ]);

        if ($validator->fails()) {
            return $response->withErrors($validator)->withInput($input);
        }

        $items = $report->items()->where('boundary_id', $boundary->id);
        $totals = (clone $items)->selectRaw('SUM(emission_result) AS subtotal, MAX(quantity) AS max_quantity')->first();
        $emission = $totals->subtotal;
        $hasUnquantifiedInputs = (float) $emission === 0.0 && $items
            ->where('quantity', '>', 0)
            ->where(fn ($query) => $query->whereNull('emission_quantified')->orWhere('emission_quantified', false))
            ->exists();

        if ((float) $totals->max_quantity <= 0 || $hasUnquantifiedInputs) {
            return $response->withErrors([
                'publication' => 'Ruang lingkup ini belum memiliki hasil emisi yang bisa dipublikasikan.',
            ])->withInput($input);
        }

        AboutCarbonPublication::query()->upsert([
            'boundary_id' => $boundary->id,
            'sustainability_report_id' => $report->id,
            'emission' => $emission,
            'basis' => $validator->validated()['basis'],
        ], uniqueBy: ['boundary_id'], update: ['sustainability_report_id', 'emission', 'basis']);

        return $response->with('status', 'Jejak karbon ditampilkan di halaman Tentang.');
    }

    public function destroy(SustainabilityReport $report, Boundary $boundary): RedirectResponse
    {
        $deleted = $boundary->aboutCarbonPublication()
            ->where('sustainability_report_id', $report->id)
            ->delete();

        return $this->backToScope($report, $boundary)
            ->with('status', $deleted ? 'Jejak karbon disembunyikan dari halaman Tentang.' : 'Hasil ini sudah tidak ditampilkan di halaman Tentang.');
    }

    private function backToScope(SustainabilityReport $report, Boundary $boundary): RedirectResponse
    {
        return redirect()->route('admin.reports.show', ['report' => $report, 'about_boundary' => $boundary->id])
            ->withFragment('about-publication-'.$boundary->id);
    }
}

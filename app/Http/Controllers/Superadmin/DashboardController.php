<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityUnit;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\Source;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $structure = [
            ['name' => 'Skema', 'description' => 'Jalur produksi yang dihitung, misalnya Gedog Tuban.', 'route' => 'superadmin.schemes.index', 'icon' => 'layers', 'count' => Scheme::query()->count(), 'unit' => 'skema'],
            ['name' => 'Boundary', 'description' => 'Batas sistem di dalam skema, dari biji hingga kain atau dari kain hingga kain batik.', 'route' => 'superadmin.boundaries.index', 'icon' => 'workflow', 'count' => Boundary::query()->count(), 'unit' => 'boundary'],
            ['name' => 'Proses', 'description' => 'Tahapan kerja di dalam satu batas sistem.', 'route' => 'superadmin.processes.index', 'icon' => 'list-tree', 'count' => Process::query()->count(), 'unit' => 'proses'],
            ['name' => 'Aktivitas', 'description' => 'Baris inventaris yang diisi kuantitasnya di kalkulator.', 'route' => 'superadmin.activities.index', 'icon' => 'list-checks', 'count' => Activity::query()->count(), 'unit' => 'aktivitas'],
            ['name' => 'Opsi', 'description' => 'Pilihan jawaban untuk aktivitas, misalnya moda transportasi.', 'route' => 'superadmin.options.index', 'icon' => 'circle-dot', 'count' => Option::query()->count(), 'unit' => 'opsi'],
        ];

        $reference = [
            ['name' => 'Satuan aktivitas', 'description' => 'Satuan yang dipakai aktivitas dan opsi.', 'route' => 'superadmin.activity-units.index', 'icon' => 'ruler', 'count' => ActivityUnit::query()->count(), 'unit' => 'satuan'],
            ['name' => 'Faktor emisi', 'description' => 'Nilai emisi per satuan, dipakai untuk menghitung hasil.', 'route' => 'superadmin.emission-factors.index', 'icon' => 'flask-conical', 'count' => EmissionFactor::query()->count(), 'unit' => 'faktor'],
            ['name' => 'Sumber', 'description' => 'Referensi ilmiah di balik setiap faktor emisi.', 'route' => 'superadmin.sources.index', 'icon' => 'book-open', 'count' => Source::query()->count(), 'unit' => 'sumber'],
        ];

        return view('superadmin.dashboard', [
            'structure' => $structure,
            'reference' => $reference,
            'missingFactors' => Activity::query()->whereNull('emission_factor_id')->whereDoesntHave('options')->count(),
        ]);
    }
}

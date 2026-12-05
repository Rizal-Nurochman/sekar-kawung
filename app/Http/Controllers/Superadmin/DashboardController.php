<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityUnit;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Scheme;
use App\Models\Source;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $schemesList = Scheme::query()
            ->withCount('boundaries')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($s) => [
                'model' => $s,
                'name' => $s->description,
                'description' => $s->boundaries_count.' boundary',
                'route' => 'superadmin.schemes.show',
                'route_param' => $s,
                'icon' => 'layers',
                'count' => $s->boundaries_count,
                'unit' => 'boundary',
            ]);

        $reference = [
            ['name' => 'Satuan aktivitas', 'description' => 'Satuan yang dipakai aktivitas dan opsi.', 'route' => 'superadmin.activity-units.index', 'route_param' => null, 'icon' => 'ruler', 'count' => ActivityUnit::query()->count(), 'unit' => 'satuan'],
            ['name' => 'Faktor emisi', 'description' => 'Nilai emisi per satuan, dipakai untuk menghitung hasil.', 'route' => 'superadmin.emission-factors.index', 'route_param' => null, 'icon' => 'flask-conical', 'count' => EmissionFactor::query()->count(), 'unit' => 'faktor'],
            ['name' => 'Sumber', 'description' => 'Referensi ilmiah di balik setiap faktor emisi.', 'route' => 'superadmin.sources.index', 'route_param' => null, 'icon' => 'book-open', 'count' => Source::query()->count(), 'unit' => 'sumber'],
            ['name' => 'Opsi', 'description' => 'Pilihan jawaban untuk aktivitas, misalnya moda transportasi.', 'route' => 'superadmin.options.index', 'route_param' => null, 'icon' => 'circle-dot', 'count' => Option::query()->count(), 'unit' => 'opsi'],
        ];

        return view('superadmin.dashboard', [
            'schemes' => $schemesList,
            'reference' => $reference,
        ]);
    }
}

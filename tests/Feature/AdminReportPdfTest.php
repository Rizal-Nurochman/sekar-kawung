<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\Source;
use App\Models\SustainabilityReport;
use App\Models\SustainabilityReportItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function adminPdfSchemeWithBoundary(): array
{
    $scheme = Scheme::factory()->create(['sort_order' => 1]);
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 1]);
    $process = Process::factory()->create(['boundary_id' => $boundary->id, 'sort_order' => 1]);
    $activity = Activity::factory()->create(['process_id' => $process->id]);

    return [$scheme, $boundary, $process, $activity];
}

it('requires auth for admin pdf', function () {
    [$scheme, $boundary, $process, $activity] = adminPdfSchemeWithBoundary();

    $report = SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan tamu pdf',
        'slug' => 'laporan-tamu-pdf',
        'total_emission' => 0,
        'is_active' => false,
    ]);

    SustainabilityReportItem::query()->create([
        'sustainability_report_id' => $report->id,
        'activity_id' => $activity->id,
        'quantity' => 1,
        'emission_result' => 1,
    ]);

    $this->get(route('admin.reports.pdf', $report))->assertRedirect(route('admin.login'));
});

it('returns pdf for existing report', function () {
    [$scheme, $boundary, $process, $activity] = adminPdfSchemeWithBoundary();

    $report = SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan Uji PDF',
        'slug' => 'laporan-uji-pdf',
        'total_emission' => 5,
        'is_active' => false,
    ]);

    SustainabilityReportItem::query()->create([
        'sustainability_report_id' => $report->id,
        'activity_id' => $activity->id,
        'quantity' => 2,
        'emission_result' => 5,
    ]);

    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.reports.pdf', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('handles empty boundary items without crashing', function () {
    $scheme = Scheme::factory()->create();
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id]);

    $report = SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan kosong',
        'slug' => 'laporan-kosong',
        'total_emission' => 0,
        'is_active' => false,
    ]);

    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.reports.pdf', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('handles source with very long link_reference without overflow crash', function () {
    $longUrl = 'https://example.com/'.str_repeat('a', 500).'.pdf';

    $source = Source::factory()->create([
        'link_reference' => $longUrl,
        'title' => 'Very long URL source',
    ]);

    $factor = EmissionFactor::factory()->create([
        'source_id' => $source->id,
        'ef_value' => 1.5,
    ]);

    $scheme = Scheme::factory()->create();
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id]);
    $process = Process::factory()->create(['boundary_id' => $boundary->id]);
    $activity = Activity::factory()->create([
        'process_id' => $process->id,
        'emission_factor_id' => $factor->id,
    ]);

    $report = SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan URL panjang',
        'slug' => 'laporan-url-panjang',
        'total_emission' => 1.5,
        'is_active' => false,
    ]);

    SustainabilityReportItem::query()->create([
        'sustainability_report_id' => $report->id,
        'activity_id' => $activity->id,
        'quantity' => 1,
        'emission_result' => 1.5,
    ]);

    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.reports.pdf', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

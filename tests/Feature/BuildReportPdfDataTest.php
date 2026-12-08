<?php

use App\Actions\Admin\UpsertReport;
use App\Actions\Pdf\BuildReportPdfData;
use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\Source;
use App\Models\SustainabilityReport;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function buildScopedPdfReport(Boundary $boundary, array $items): SustainabilityReport
{
    return app(UpsertReport::class)->handle([
        'scheme_id' => $boundary->scheme_id,
        'boundary_id' => $boundary->id,
        'is_active' => true,
        'items' => $items,
    ]);
}

it('builds pdf data for only the requested boundary', function () {
    $scheme = Scheme::factory()->create();
    $first = Boundary::factory()->for($scheme)->create(['description' => 'Ruang lingkup pertama']);
    $second = Boundary::factory()->for($scheme)->create(['description' => 'Ruang lingkup kedua']);
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $firstActivity = Activity::factory()->for(Process::factory()->for($first))->for($factor)->create();
    $secondActivity = Activity::factory()->for(Process::factory()->for($second))->for($factor)->create();

    $report = buildScopedPdfReport($second, [
        ['activity_id' => $firstActivity->id, 'quantity' => 18],
        ['activity_id' => $secondActivity->id, 'quantity' => 10],
    ]);

    $data = BuildReportPdfData::fromPersistedBoundary($report, $first->id);

    expect($data)->not->toBeNull()
        ->and($data['boundaries'])->toHaveCount(1)
        ->and($data['boundaries']->first()['id'])->toBe($first->id)
        ->and($data['boundaries']->first()['description'])->toBe('Ruang lingkup pertama')
        ->and($data['total_emission'])->toEqual(45.0)
        ->and($data['meta']['scope_count'])->toBe(1)
        ->and($data['scheme_totals'])->toHaveCount(1)
        ->and($data['scheme_totals']->first()['total'])->toEqual(45.0);
});

it('returns null when the boundary has no rows in the report', function () {
    $scheme = Scheme::factory()->create();
    $first = Boundary::factory()->for($scheme)->create();
    $second = Boundary::factory()->for($scheme)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 1]);
    $activity = Activity::factory()->for(Process::factory()->for($first))->for($factor)->create();

    $report = buildScopedPdfReport($first, [
        ['activity_id' => $activity->id, 'quantity' => 5],
    ]);

    expect(BuildReportPdfData::fromPersistedBoundary($report, $second->id))->toBeNull();
});

it('returns null when the report has no items', function () {
    $boundary = Boundary::factory()->create();
    $report = buildScopedPdfReport($boundary, []);

    expect(BuildReportPdfData::fromPersistedBoundary($report, $boundary->id))->toBeNull();
});

it('prefers the option emission source in scoped pdf data', function () {
    $boundary = Boundary::factory()->create();
    $activitySource = Source::factory()->create(['title' => 'Sumber aktivitas']);
    $optionSource = Source::factory()->create(['title' => 'Sumber opsi']);
    $activityFactor = EmissionFactor::factory()->for($activitySource)->create(['ef_value' => 1]);
    $optionFactor = EmissionFactor::factory()->for($optionSource)->create(['ef_value' => 2]);
    $activity = Activity::factory()->for(Process::factory()->for($boundary))->for($activityFactor)->create();
    $option = Option::factory()->for($optionFactor, 'emissionFactor')->create();
    $activity->options()->attach($option);

    $report = buildScopedPdfReport($boundary, [[
        'activity_id' => $activity->id,
        'option_id' => $option->id,
        'quantity' => 2,
    ]]);

    $data = BuildReportPdfData::fromPersistedBoundary($report, $boundary->id);

    expect($data['sources'])->toHaveCount(1)
        ->and($data['sources']->first()['title'])->toBe('Sumber opsi');
});

it('keeps boolean activity metadata in scoped pdf data', function () {
    $boundary = Boundary::factory()->create();
    $activity = Activity::factory()
        ->for(Process::factory()->for($boundary))
        ->boolean()
        ->create(['description' => 'Aktivitas manual']);
    $report = buildScopedPdfReport($boundary, [
        ['activity_id' => $activity->id, 'quantity' => 1],
    ]);

    $data = BuildReportPdfData::fromPersistedBoundary($report, $boundary->id);
    $row = $data['boundaries']->first()['items']->first();

    expect($row['is_boolean'])->toBeTrue()
        ->and($row['input_type'])->toBe('boolean')
        ->and($row['activity'])->toBe('Aktivitas manual');
});

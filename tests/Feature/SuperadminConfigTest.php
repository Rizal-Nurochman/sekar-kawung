<?php

use App\Models\Activity;
use App\Models\ActivityUnit;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\Source;
use App\Models\SustainabilityReport;
use App\Models\SustainabilityReportItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->superadmin()->create();
});

it('redirects guests away from config pages', function (): void {
    $this->get(route('superadmin.schemes.index'))->assertRedirect('/admin/login');
    $this->get(route('superadmin.sources.create'))->assertRedirect('/admin/login');
    $this->get(route('superadmin.dashboard'))->assertRedirect('/admin/login');
});

it('returns 404 for admin role on config routes', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('superadmin.schemes.index'))
        ->assertNotFound();

    $this->actingAs($admin)
        ->get(route('superadmin.dashboard'))
        ->assertNotFound();
});

it('allows superadmin role on config routes', function (): void {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin)
        ->get(route('superadmin.schemes.index'))
        ->assertOk();
});

it('allows admin role on dashboard and non-config admin routes', function (): void {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.reports.index'))
        ->assertOk();
});

it('creates the full master chain through config endpoints', function (): void {
    $this->actingAs($this->user);

    $this->get(route('superadmin.dashboard'))->assertOk()->assertSee('Skema', false);

    // Scheme.
    $this->post(route('superadmin.schemes.store'), [
        'description' => 'Skema Batik',
        'sort_order' => 1,
    ])->assertRedirect(route('superadmin.schemes.index'));

    $scheme = Scheme::query()->where('description', 'Skema Batik')->firstOrFail();

    // Validation: description is required.
    $this->post(route('superadmin.schemes.store'), [
        'description' => '',
        'sort_order' => 0,
    ])->assertSessionHasErrors('description');

    // Activity unit + uniqueness.
    $this->post(route('superadmin.activity-units.store'), [
        'unit_name' => 'kWh',
    ])->assertRedirect(route('superadmin.activity-units.index'));

    $this->post(route('superadmin.activity-units.store'), [
        'unit_name' => 'kWh',
    ])->assertSessionHasErrors('unit_name');

    $unit = ActivityUnit::query()->where('unit_name', 'kWh')->firstOrFail();

    // Source.
    $this->post(route('superadmin.sources.store'), [
        'title' => 'IPCC 2006',
        'link_reference' => 'https://example.com/ipcc',
    ])->assertRedirect(route('superadmin.sources.index'));

    $source = Source::query()->where('title', 'IPCC 2006')->firstOrFail();

    // Emission factor.
    $this->post(route('superadmin.emission-factors.store'), [
        'source_id' => $source->id,
        'unit_name' => 'kg CO2e/kWh',
        'ef_value' => 0.85,
    ])->assertRedirect(route('superadmin.emission-factors.index'));

    $factor = EmissionFactor::query()->where('unit_name', 'kg CO2e/kWh')->firstOrFail();

    // Option.
    $this->post(route('superadmin.options.store'), [
        'activity_unit_id' => $unit->id,
        'emission_factor_id' => $factor->id,
        'description' => 'Listrik PLN',
    ])->assertRedirect(route('superadmin.options.index'));

    $option = Option::query()->where('description', 'Listrik PLN')->firstOrFail();

    // Boundary → process → activity chain.
    $this->post(route('superadmin.boundaries.store'), [
        'scheme_id' => $scheme->id,
        'description' => 'Boundary Pewarnaan',
        'sort_order' => 1,
    ])->assertRedirect(route('superadmin.boundaries.index'));

    $boundary = Boundary::query()->where('description', 'Boundary Pewarnaan')->firstOrFail();

    $this->post(route('superadmin.processes.store'), [
        'boundary_id' => $boundary->id,
        'description' => 'Proses Pencelupan',
        'sort_order' => 1,
    ])->assertRedirect(route('superadmin.processes.index'));

    $process = Process::query()->where('description', 'Proses Pencelupan')->firstOrFail();

    $this->post(route('superadmin.activities.store'), [
        'process_id' => $process->id,
        'activity_unit_id' => $unit->id,
        'emission_factor_id' => $factor->id,
        'description' => 'Pemakaian listrik pencelupan',
        'sort_order' => 1,
    ])->assertRedirect(route('superadmin.activities.index'));

    $activity = Activity::query()->where('description', 'Pemakaian listrik pencelupan')->firstOrFail();

    expect($activity->activity_unit_id)->toBe($unit->id)
        ->and($activity->emission_factor_id)->toBe($factor->id);

    $this->get(route('superadmin.activities.index'))->assertOk()->assertSee('Pemakaian listrik pencelupan', false);
    $this->get(route('superadmin.activity-units.index'))->assertOk()->assertSee('kWh', false);

    // Update works through the same Request.
    $this->put(route('superadmin.schemes.update', $scheme), [
        'description' => 'Skema Batik Revisi',
        'sort_order' => 2,
    ])->assertRedirect(route('superadmin.schemes.index'));

    expect($scheme->refresh()->description)->toBe('Skema Batik Revisi');

    // Deleting an unreferenced option succeeds.
    $this->delete(route('superadmin.options.destroy', $option))
        ->assertRedirect(route('superadmin.options.index'));

    $this->assertDatabaseMissing('options', ['id' => $option->id]);
});

it('syncs the activity-option pivot', function (): void {
    $this->actingAs($this->user);

    $activity = Activity::factory()->create();
    $optionA = Option::factory()->create();
    $optionB = Option::factory()->create();

    $this->get(route('superadmin.activity-options.edit', $activity))->assertOk();

    $this->put(route('superadmin.activity-options.update', $activity), [
        'option_ids' => [$optionA->id, $optionB->id],
    ])->assertRedirect(route('superadmin.activities.index'));

    expect($activity->refresh()->options->pluck('id')->sort()->values()->all())
        ->toBe(collect([$optionA->id, $optionB->id])->sort()->values()->all());

    // Unknown option ids are rejected and the pivot is untouched.
    $this->put(route('superadmin.activity-options.update', $activity), [
        'option_ids' => [999999],
    ])->assertSessionHasErrors('option_ids.0');

    expect($activity->refresh()->options)->toHaveCount(2);

    // Syncing an empty list detaches everything.
    $this->put(route('superadmin.activity-options.update', $activity), [
        'option_ids' => [],
    ])->assertRedirect(route('superadmin.activities.index'));

    expect($activity->refresh()->options)->toHaveCount(0);
});

it('blocks deletion of a record still referenced by a report', function (): void {
    $this->actingAs($this->user);

    // NOTE: master-table FKs themselves use cascade/nullOnDelete, so the only
    // genuine FK-violation path is via sustainability reports/items which use
    // restrictOnDelete. This exercises DeleteMasterRecord's friendly error.
    $scheme = Scheme::factory()->create();
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id]);
    $activity = Activity::factory()->create();

    $report = SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan Terkait',
        'slug' => 'laporan-terkait',
        'total_emission' => 1,
        'is_active' => false,
    ]);

    SustainabilityReportItem::query()->create([
        'sustainability_report_id' => $report->id,
        'activity_id' => $activity->id,
        'option_id' => null,
        'quantity' => 1,
        'emission_result' => 1,
    ]);

    $this->delete(route('superadmin.schemes.destroy', $scheme))
        ->assertSessionHasErrors('general');

    $this->assertDatabaseHas('schemes', ['id' => $scheme->id]);

    $this->delete(route('superadmin.activities.destroy', $activity))
        ->assertSessionHasErrors('general');

    $this->assertDatabaseHas('activities', ['id' => $activity->id]);
});

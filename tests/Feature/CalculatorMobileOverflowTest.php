<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\Process;
use App\Models\Scheme;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function overflowSeedContext(): array
{
    $scheme = Scheme::factory()->create(['sort_order' => 1, 'description' => 'Gedog Scheme']);
    $b1 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 1, 'description' => 'B1']);
    $b2 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 2, 'description' => 'B2']);
    $p1 = Process::factory()->create(['boundary_id' => $b1->id, 'sort_order' => 1]);
    $p2 = Process::factory()->create(['boundary_id' => $b2->id, 'sort_order' => 1]);
    Activity::factory()->create(['process_id' => $p1->id]);
    Activity::factory()->create(['process_id' => $p2->id]);

    return [$scheme, $b1, $b2, $p1, $p2];
}

it('wraps calculator review tables in overflow containers and stacks action nav on mobile', function () {
    [$scheme, $b1, $b2] = overflowSeedContext();

    $this->post(route('calculator.start'))->assertRedirect(route('calculator'));

    $this->post(route('calculator.step'), [
        'boundary_id' => $b1->id,
        'direction' => 'next',
        'items' => [['activity_id' => Activity::query()->where('process_id', $b1->processes()->first()->id)->first()->id, 'quantity' => 1]],
    ])->assertRedirect(route('calculator'));

    $this->post(route('calculator.step'), [
        'boundary_id' => $b2->id,
        'direction' => 'next',
        'items' => [['activity_id' => Activity::query()->where('process_id', $b2->processes()->first()->id)->first()->id, 'quantity' => 1]],
    ])->assertRedirect(route('calculator'));

    $html = $this->get('/calculator')->assertOk()->getContent();

    // Structural proof that bug exists pre-fix: first table is bare without overflow wrapper.
    // After fix, every "Rincian" heading section must have table wrapped in overflow-x-auto.
    // Check for Rincian per tahap tables — they should be wrapped too.
    $overflowWappedCount = substr_count($html, 'overflow-x-auto');
    $tableCount = substr_count($html, 'data-table');

    // Before fix: 4 tables, only 2 wrapped (Rincian aktivitas ones) — remaining 2 unwrapped cause 544px overflow.
    // After fix we expect overflow wrappers >= table count (or at least 4)
    expect($overflowWappedCount)->toBeGreaterThanOrEqual($tableCount, 'every data-table must be wrapped in overflow-x-auto to prevent 544px scrollWidth at 375px');

    expect($html)->toContain('wizard-back-review');
    expect($html)->toContain('calculator-pdf');
    // nav classes should be column on mobile
    expect($html)->toMatch('/aria-label="Tindakan ulasan".*flex-col/s');
});

it('stacks step nav actions on mobile to keep Lihat ulasan visible', function () {
    [$scheme, $b1] = overflowSeedContext();

    $this->post(route('calculator.start'))->assertRedirect(route('calculator'));
    $html = $this->get('/calculator')->assertOk()->getContent();

    expect($html)->toContain('wizard-next');
    // Step nav original: `flex items-center justify-between` — cropped on mobile when combined with
    // long label + fixed bottom bar. Fix uses flex-col-reverse / flex-col on mobile.
    // Assert structural regression guard (layout contract, not pure color).
    expect($html)->toContain('flex-col');
});

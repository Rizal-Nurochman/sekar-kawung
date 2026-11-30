<?php

use App\Actions\Public\CalculatorWizard;
use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\SustainabilityReport;
use App\Models\SustainabilityReportItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders Skema Kustom option in the picker with distinct copy', function () {
    Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    Boundary::factory()->create(['scheme_id' => Scheme::query()->first()->id, 'sort_order' => 1]);

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Racik Aktivitas Sendiri', false)
        ->assertSee('value="custom"', false)
        ->assertSee('Sekar Kawung', false)
        ->assertSee('Kustom', false)
        ->assertSee('optgroup', false)
        ->assertSee('hero-mark.png', false);
});

it('starts custom mode via scheme_id=custom and shows custom canvas', function () {
    Scheme::factory()->create();

    $this->post(route('calculator.start'), ['scheme_id' => 'custom'])->assertRedirect(route('calculator'));

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Racik Aktivitas Sendiri', false)
        ->assertSee('customSchemeBuilder', false)
        ->assertDontSee('Ruang Lingkup', false);

    expect(app(CalculatorWizard::class)->isCustomMode())->toBeTrue();
});

it('saves custom entries with quantities and shows them in review', function () {
    $process = Process::factory()->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $activity = Activity::factory()->create([
        'process_id' => $process->id,
        'emission_factor_id' => $factor->id,
        'description' => 'Aktivitas Kustom Uji',
    ]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom'])->assertRedirect();

    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 4, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ])->assertRedirect(route('calculator'));

    $this->post(route('calculator.custom.review'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 4, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ])->assertRedirect(route('calculator'));

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Racik Aktivitas Sendiri', false)
        ->assertSee('Aktivitas Kustom Uji', false)
        ->assertSee('kg CO2e', false)
        ->assertSee('id="calculator-print"', false)
        ->assertSee('Kontribusi terbesar', false);

    expect(SustainabilityReport::query()->count())->toBe(0)
        ->and(SustainabilityReportItem::query()->count())->toBe(0);
});

it('stashes custom when switching to official and restores on return', function () {
    $scheme = Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 1]);
    $process = Process::factory()->create(['boundary_id' => $boundary->id]);
    $activity = Activity::factory()->create(['process_id' => $process->id]);

    // Start custom
    $this->post(route('calculator.start'), ['scheme_id' => 'custom'])->assertRedirect();

    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 5, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ])->assertRedirect();

    // Switch to official - should stash custom
    $this->post(route('calculator.start'), ['scheme_id' => (string) $scheme->id])->assertRedirect();

    $wizard = app(CalculatorWizard::class);
    expect($wizard->isCustomMode())->toBeFalse();
    expect($wizard->customStash())->not->toBeEmpty();

    // Switch back to custom - should restore stash
    $this->post(route('calculator.start'), ['scheme_id' => 'custom'])->assertRedirect();

    $wizard = app(CalculatorWizard::class);
    expect($wizard->isCustomMode())->toBeTrue();
    expect($wizard->customEntries())->not->toBeEmpty();
    expect($wizard->customEntries()[0]['quantity'])->toBe(5.0);
});

it('rejects custom entry with option not belonging to activity', function () {
    $process = Process::factory()->create();
    $activity = Activity::factory()->create(['process_id' => $process->id]);
    $foreignOption = Option::factory()->create();

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);

    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => $foreignOption->id, 'quantity' => 5],
        ],
    ])->assertSessionHasErrors('items.0.option_id');

    expect(SustainabilityReport::query()->count())->toBe(0);
});

it('exclusive total in custom mode no official boundaries shown', function () {
    $scheme = Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 1, 'description' => 'Boundary Gedog']);
    Process::factory()->create(['boundary_id' => $boundary->id]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Racik Aktivitas Sendiri', false)
        ->assertDontSee('Ruang Lingkup Gedog', false)
        ->assertSee('Total sementara', false);
});

it('counts zero-emission heritage rows correctly in custom review', function () {
    $process = Process::factory()->create();
    $heritage = Activity::factory()->withoutEmissionFactor()->withoutUnit()->create([
        'process_id' => $process->id,
        'description' => 'Tahap Manual Kustom',
    ]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);

    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $heritage->id, 'option_id' => null, 'quantity' => 9, 'sort' => 0, 'uid' => 'c_h'],
        ],
    ])->assertRedirect();

    $this->post(route('calculator.custom.review'), [
        'items' => [
            ['activity_id' => $heritage->id, 'option_id' => null, 'quantity' => 9, 'sort' => 0, 'uid' => 'c_h'],
        ],
    ])->assertRedirect();

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Tahap manual tanpa emisi', false)
        ->assertSee('Tahap Manual Kustom', false);
});

it('allows duplicate activity picks and sums per row', function () {
    $process = Process::factory()->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.0]);
    $activity = Activity::factory()->create([
        'process_id' => $process->id,
        'emission_factor_id' => $factor->id,
    ]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);

    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 3, 'sort' => 0, 'uid' => 'c_0'],
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 4, 'sort' => 1, 'uid' => 'c_1'],
        ],
    ])->assertRedirect();

    $wizard = app(CalculatorWizard::class);
    $review = $wizard->customReviewData();

    // 3*2 + 4*2 = 14
    expect($review['total'])->toBe(14.0)
        ->and($review['count'])->toBe(2);
});

it('custom canvas with zero rows shows empty copy and add button', function () {
    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Belum ada aktivitas', false)
        ->assertSee('Tambah aktivitas', false);
});

it('reset clears custom entries and stash', function () {
    $process = Process::factory()->create();
    $activity = Activity::factory()->create(['process_id' => $process->id]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);
    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 5, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ]);

    $this->post(route('calculator.reset'))->assertRedirect(route('calculator'));

    $wizard = app(CalculatorWizard::class);
    expect($wizard->customEntries())->toBeEmpty();
    expect($wizard->customStash())->toBeEmpty();
    expect($wizard->isCustomMode())->toBeFalse();
});

it('back from custom review returns to canvas with rows preserved', function () {
    $process = Process::factory()->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 1.0]);
    $activity = Activity::factory()->create([
        'process_id' => $process->id,
        'emission_factor_id' => $factor->id,
    ]);

    $this->post(route('calculator.start'), ['scheme_id' => 'custom']);
    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 2, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ]);
    $this->post(route('calculator.custom.review'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 2, 'sort' => 0, 'uid' => 'c_0'],
        ],
    ]);

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Total akhir', false);

    $this->post(route('calculator.custom.backFromReview'))->assertRedirect(route('calculator'));

    $this->get(route('calculator'))->assertOk()
        ->assertSee('Racik Aktivitas Sendiri', false)
        ->assertSee('data-custom-row', false);

    expect(app(CalculatorWizard::class)->customEntries())->not->toBeEmpty();
});

it('stores and restores custom entries across stash/restore cycle unit', function () {
    $process = Process::factory()->create();
    $activity = Activity::factory()->create(['process_id' => $process->id]);

    $wizard = app(CalculatorWizard::class);
    $wizard->startCustom();
    expect($wizard->isCustomMode())->toBeTrue()
        ->and($wizard->customEntries())->toBeEmpty();

    $wizard->saveCustomEntries([
        ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 7, 'sort' => 0, 'uid' => 'c_u'],
    ]);

    expect($wizard->customEntries())->toHaveCount(1);

    $wizard->stashCustom();
    expect($wizard->isCustomMode())->toBeFalse();
    expect($wizard->customEntries())->toBeEmpty();
    expect($wizard->customStash())->toHaveCount(1);

    $wizard->restoreCustomStash();
    expect($wizard->isCustomMode())->toBeTrue();
    expect($wizard->customEntries())->toHaveCount(1);
    expect($wizard->customEntries()[0]['quantity'])->toBe(7.0);
});

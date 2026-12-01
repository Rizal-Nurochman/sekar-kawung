<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Process;
use App\Models\Scheme;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function pdfContext(): array
{
    $scheme = Scheme::factory()->create(['sort_order' => 1]);
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 1]);
    $process = Process::factory()->create(['boundary_id' => $boundary->id, 'sort_order' => 1]);

    return [$scheme, $boundary, $process];
}

it('redirects when no review state for pdf', function () {
    $this->get(route('calculator.pdf'))->assertRedirect(route('calculator'));
});

it('returns pdf when in official review state', function () {
    [$scheme, $boundary, $process] = pdfContext();

    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $activity = Activity::factory()->create([
        'process_id' => $process->id,
        'emission_factor_id' => $factor->id,
    ]);

    $this->post(route('calculator.start'))->assertRedirect();

    $this->post(route('calculator.step'), [
        'boundary_id' => $boundary->id,
        'direction' => 'next',
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 4],
        ],
    ])->assertRedirect();

    $response = $this->get(route('calculator.pdf'));
    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    // content-disposition contains pdf filename
    expect($response->headers->get('content-disposition'))->toContain('.pdf');
});

it('returns pdf in custom review mode even with zero filled items', function () {
    $activity = Activity::factory()->create();

    // Start custom mode via scheme picker
    $this->post(route('calculator.start'), ['scheme_id' => 'custom'])->assertRedirect();

    // Save zero entries then go to review
    $this->post(route('calculator.custom.save'), [
        'items' => [
            ['activity_id' => $activity->id, 'option_id' => null, 'quantity' => 0, 'sort' => 0],
        ],
    ])->assertRedirect();

    $this->post(route('calculator.custom.review'))->assertRedirect();

    $response = $this->get(route('calculator.pdf'));
    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
});

it('does not 500 when session expired but pdf requested', function () {
    // No session at all → should redirect, not throw
    $response = $this->get(route('calculator.pdf'));
    $response->assertRedirect(route('calculator'));
});

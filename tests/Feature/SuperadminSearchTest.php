<?php

use App\Models\ActivityUnit;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Scheme;
use App\Models\Source;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->superadmin = User::factory()->superadmin()->create();
    $this->actingAs($this->superadmin);
});

it('searches schemes by description', function (): void {
    Scheme::factory()->create(['description' => 'Gedog Tuban']);
    Scheme::factory()->create(['description' => 'Tenun ATBM Pisano']);

    $this->get(route('superadmin.schemes.index', ['q' => 'gedog']))
        ->assertOk()
        ->assertSee('Gedog Tuban', false)
        ->assertDontSee('Tenun ATBM Pisano', false);
});

it('searches sources across title and link_reference', function (): void {
    Source::factory()->create(['title' => 'IPCC 2019', 'link_reference' => 'https://example.com/ipcc']);
    Source::factory()->create(['title' => 'Other', 'link_reference' => 'https://other.example/doc']);

    $this->get(route('superadmin.sources.index', ['q' => 'ipcc']))
        ->assertOk()
        ->assertSee('IPCC 2019', false);
});

it('searches emission factors, units and options', function (): void {
    ActivityUnit::factory()->create(['unit_name' => 'kWh listrik']);
    EmissionFactor::factory()->create(['unit_name' => 'kg CO2/kWh']);
    Option::factory()->create(['description' => 'Sepeda Motor']);

    $this->get(route('superadmin.activity-units.index', ['q' => 'kWh']))
        ->assertOk()
        ->assertSee('kWh listrik', false);

    $this->get(route('superadmin.emission-factors.index', ['q' => 'kWh']))
        ->assertOk()
        ->assertSee('kg CO2/kWh', false);

    $this->get(route('superadmin.options.index', ['q' => 'Sepeda']))
        ->assertOk()
        ->assertSee('Sepeda Motor', false);
});

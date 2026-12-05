<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Scheme;
use Database\Seeders\LcaMasterDataSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('seeds every LCA master data table with the expected row count', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $this->assertDatabaseCount('schemes', 2);
    $this->assertDatabaseCount('boundaries', 4);
    expect(Boundary::query()->orderBy('id')->pluck('description')->all())->toBe([
        'Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban',
        'Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban',
        'Proses Produksi dari Biji Kapas Sampai Jadi Kain Tenun ATBM Pisano',
        'Proses dari Kain Tenun ATBM Pisano sampai Kain Batik Tenun ATBM Pisano',
    ]);
    // Revised per TABEL PCF 2026: units 5->10, sources 13->15, EF 16->18, options 7->8, pivot 54->64
    $this->assertDatabaseCount('processes', 17);
    $this->assertDatabaseCount('activity_units', 10);
    $this->assertDatabaseCount('sources', 15);
    $this->assertDatabaseCount('emission_factors', 18);
    $this->assertDatabaseCount('options', 8);
    $this->assertDatabaseCount('activities', 59);
    $this->assertDatabaseCount('activity_option', 64);
});

it('links the seeded scheme hierarchy', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $this->assertDatabaseHas('schemes', ['description' => 'Biji Kapas sampai Kain Batik Gedog Tuban']);
    $this->assertDatabaseHas('schemes', ['description' => 'Biji Kapas sampai Kain Batik Tenun ATBM Pisano']);

    $scheme = Scheme::query()->where('description', 'Biji Kapas sampai Kain Batik Gedog Tuban')->firstOrFail();

    expect($scheme->boundaries)->toHaveCount(2)
        ->and($scheme->boundaries->first()->processes)->toHaveCount(5)
        ->and($scheme->boundaries->last()->processes)->toHaveCount(4);
});

it('attaches the transport and fuel options to the expected activities', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $transportActivity = Activity::query()->findOrFail(18);
    $fuelActivity = Activity::query()->findOrFail(40);

    expect($transportActivity->activity_unit_id)->toBeNull()
        ->and($transportActivity->emission_factor_id)->toBeNull()
        ->and($transportActivity->options)->toHaveCount(6)
        ->and($fuelActivity->options->pluck('description')->all())->toBe(['RON 92', 'RON 98']);
});

it('marks Tosa as a quantified option after revision', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $tosa = Option::query()->where('description', 'Tosa')->firstOrFail();

    expect($tosa->activity_unit_id)->toBe(8)
        ->and($tosa->emission_factor_id)->toBe(12);
    expect($tosa->emissionFactor->ef_value)->toBe('0.8150000000');

    // Truk now split into Kecil + Besar
    $trukKecil = Option::query()->where('description', 'Truk Kecil')->firstOrFail();
    $trukBesar = Option::query()->where('description', 'Truk Besar')->firstOrFail();

    expect($trukKecil->emissionFactor->ef_value)->toBe('0.8150000000')
        ->and($trukBesar->emissionFactor->ef_value)->toBe('0.7410000000');
});

it('stores the seeded emission factor with ten decimal places', function () {
    $this->seed(LcaMasterDataSeeder::class);

    // Revised: EF 11 is now 0.408 mobil-diesel (was 0.0028), EF 9 is 0.11 motor
    expect(EmissionFactor::query()->findOrFail(11)->ef_value)->toBe('0.4080000000')
        ->and(EmissionFactor::query()->findOrFail(9)->ef_value)->toBe('0.1100000000');
});

it('orders the seeded schemes by their sort order', function () {
    $this->seed(LcaMasterDataSeeder::class);

    expect(Scheme::query()->orderBy('sort_order')->pluck('description')->all())
        ->toBe(['Biji Kapas sampai Kain Batik Gedog Tuban', 'Biji Kapas sampai Kain Batik Tenun ATBM Pisano']);
});

it('can be seeded twice without duplicating rows', function () {
    $this->seed(LcaMasterDataSeeder::class);
    $this->seed(LcaMasterDataSeeder::class);

    $this->assertDatabaseCount('schemes', 2);
    $this->assertDatabaseCount('activities', 59);
    $this->assertDatabaseCount('activity_option', 64);
});

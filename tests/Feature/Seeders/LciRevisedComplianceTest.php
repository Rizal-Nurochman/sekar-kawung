<?php

use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Source;
use Database\Seeders\LcaMasterDataSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

it('matches revised LCI spreadsheet values exactly', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $expected = [
        1 => '0.8700000000', // pupuk organik mandiri rows 2,5,29,32
        2 => '3.2600000000', // diesel rows 4,31
        3 => '0.8700000000', // electric pump / lampu rows 4b,15,40,48
        4 => '0.9000000000', // pestisida rows 6,33
        5 => '0.5900000000', // malam rows 14,47
        6 => '0.8700000000', // lampu
        7 => '2.9850000000', // LPG gas kompor / pasta rows 16,19,49,51,52
        8 => '2.9850000000', // gas perebusan row 18 normalized
        9 => '0.1100000000', // motor row 17 variant
        10 => '0.3140000000', // mobil-bensin
        11 => '0.4080000000', // mobil-diesel
        12 => '0.8150000000', // tosa
        13 => '0.1430000000', // kayu bakar row 22,26
        14 => '2.3900000000', // RON92 rows 38,42
        15 => '2.4100000000', // RON98
        16 => '0.1430000000', // kayu duplicate row 54c
        17 => '0.8150000000', // truk kecil
        18 => '0.7410000000', // truk besar
    ];

    foreach ($expected as $id => $value) {
        expect(EmissionFactor::findOrFail($id)->ef_value)->toBe($value, "EF $id mismatch");
    }
});

it('has no old CO bug units and all transport is kg CO2/km', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $all = EmissionFactor::all();

    // Old bug: kg CO/km, CO2 g/km, kg CO2e/kg of materials generic
    $buggyCO = $all->filter(fn ($ef) => str_contains($ef->unit_name, 'CO/km') && ! str_contains($ef->unit_name, 'CO₂/km'));
    expect($buggyCO)->toBeEmpty('Found old CO bug units: '.$buggyCO->pluck('unit_name')->join(', '));

    $buggyG = $all->filter(fn ($ef) => str_contains(strtolower($ef->unit_name), 'g/km'));
    expect($buggyG)->toBeEmpty('Found old g/km units');

    $genericMaterial = $all->filter(fn ($ef) => $ef->unit_name === 'kg CO2e/kg of materials');
    expect($genericMaterial)->toBeEmpty('Found old generic material unit');

    // Transport EFs 9-12,17,18 must be kg CO2/km
    foreach ([9, 10, 11, 12, 17, 18] as $tid) {
        expect(EmissionFactor::findOrFail($tid)->unit_name)->toBe('kg CO₂/km');
    }

    // Wood EFs must be specific
    foreach ([13, 16] as $wid) {
        expect(EmissionFactor::findOrFail($wid)->unit_name)->toBe('kg CO₂e/kg kayu bakar');
    }

    // LPG EFs must be normalized
    foreach ([7, 8] as $lid) {
        expect(EmissionFactor::findOrFail($lid)->unit_name)->toBe('kg CO₂/kg LPG');
    }
});

it('has Tosa quantified and Truk split into Kecil and Besar', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $tosa = Option::where('description', 'Tosa')->firstOrFail();
    expect($tosa->activity_unit_id)->toBe(8)
        ->and($tosa->emission_factor_id)->not->toBeNull();
    expect($tosa->emissionFactor->ef_value)->toBe('0.8150000000');

    $kecil = Option::where('description', 'Truk Kecil')->firstOrFail();
    $besar = Option::where('description', 'Truk Besar')->firstOrFail();
    expect($kecil->emissionFactor->ef_value)->toBe('0.8150000000')
        ->and($besar->emissionFactor->ef_value)->toBe('0.7410000000');

    // Old generic Truk should not exist
    expect(Option::where('description', 'Truk')->exists())->toBeFalse();
});

it('has clean WRI v5 source links without chatgpt params', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $sources = Source::all();

    // No source should contain utm_source=chatgpt or __cf_chl_rt_tk
    foreach ($sources as $s) {
        if ($s->link_reference) {
            expect($s->link_reference)->not->toContain('chatgpt', "Source {$s->id} has chatgpt param")
                ->not->toContain('__cf_chl', "Source {$s->id} has cloudflare param");
        }
    }

    // WRI v5 sources must point to v5 pdf
    $wriV5Ids = [2, 8, 9, 10, 13];
    foreach ($wriV5Ids as $id) {
        $src = Source::findOrFail($id);
        expect($src->link_reference)->toContain('Methodology%20for%20Calculating%20Individual%20Emissions%20from%20Goods%20Deliveries%2C%20and%20Marine%20and%20Aviation%20Transport%20v5.pdf');
    }

    // WRI 2020 sources
    foreach ([11, 12] as $id) {
        $src = Source::findOrFail($id);
        expect($src->link_reference)->toContain('TN_Indonesia%20Zero%20Emissions%20Application%20%28EMISI%29.pdf');
    }

    // No null link for id6, id12 (previously null)
    expect(Source::findOrFail(6)->link_reference)->not->toBeNull()
        ->and(Source::findOrFail(12)->link_reference)->not->toBeNull();

    // New sources 14,15 exist
    expect(Source::findOrFail(14)->title)->toContain('IPCC Volume 2')
        ->and(Source::findOrFail(15)->title)->toContain('European Union');
});

it('covers all transport activities with 6 options each', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $transportActivities = [18, 25, 39, 41, 43, 45, 47, 48, 52, 56];
    $db = DB::table('activity_option')
        ->whereIn('activity_id', $transportActivities)
        ->selectRaw('activity_id, count(*) as c')
        ->groupBy('activity_id')
        ->pluck('c', 'activity_id');

    foreach ($transportActivities as $actId) {
        expect($db[$actId] ?? 0)->toBe(6, "Activity $actId should have 6 transport options");
    }

    $this->assertDatabaseCount('activity_option', 64);
});

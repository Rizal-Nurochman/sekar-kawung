<?php

use App\Models\Boundary;
use App\Models\Scheme;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedPublicSchemes(): array
{
    $gedog = Scheme::factory()->create([
        'description' => 'Biji Kapas sampai Kain Batik Gedog Tuban',
        'sort_order' => 1,
    ]);
    $atbm = Scheme::factory()->create([
        'description' => 'Biji Kapas sampai Kain Batik Tenun ATBM Pisano',
        'sort_order' => 2,
    ]);

    Boundary::factory()->for($gedog)->create([
        'sort_order' => 1,
        'description' => 'Proses Produksi Gedog',
    ]);
    Boundary::factory()->for($atbm)->create([
        'sort_order' => 1,
        'description' => 'Proses Produksi ATBM',
    ]);

    return [$gedog, $atbm];
}

it('selects a scheme from the picker and starts the wizard', function () {
    [$gedog] = seedPublicSchemes();

    $page = visit('/calculator');

    $page->assertVisible('#start-scheme-trigger')
        ->click('#start-scheme-trigger')
        ->assertVisible('#start-scheme-listbox')
        ->click('#start-scheme-listbox [role="option"]:has-text("Gedog Tuban")')
        ->assertAttribute('#start-scheme-trigger', 'aria-expanded', 'false')
        ->assertSeeIn('#start-scheme-value', 'Gedog Tuban')
        ->click('#start-calculator')
        ->assertSee('Ruang Lingkup 1 :')
        ->assertSee($gedog->description)
        ->assertNoJavaScriptErrors();
});

it('selects a scheme with the keyboard and closes the picker with escape', function () {
    seedPublicSchemes();

    $page = visit('/calculator');

    $page->keys('#start-scheme-trigger', 'ArrowDown')
        ->assertVisible('#start-scheme-listbox')
        ->keys('#start-scheme-trigger', 'Escape')
        ->assertAttribute('#start-scheme-trigger', 'aria-expanded', 'false')
        ->keys('#start-scheme-trigger', 'ArrowDown')
        ->keys('#start-scheme-trigger', 'ArrowDown')
        ->keys('#start-scheme-trigger', 'Enter')
        ->assertAttribute('#start-scheme-trigger', 'aria-expanded', 'false')
        ->assertSeeIn('#start-scheme-value', 'Biji Kapas sampai Kain Batik Gedog Tuban')
        ->assertNoJavaScriptErrors();
});

it('restarts the wizard when a different scheme is chosen from the compact picker', function () {
    seedPublicSchemes();

    $page = visit('/calculator');

    $page->click('#start-scheme-trigger')
        ->click('#start-scheme-listbox [role="option"]:has-text("Gedog Tuban")')
        ->click('#start-calculator')
        ->assertSee('Ruang Lingkup 1 :');

    $page->click('#scheme-picker-trigger')
        ->assertVisible('#scheme-picker-listbox')
        ->assertSee('Isian yang sudah tersimpan akan dihapus dan diganti dengan skema yang baru.')
        ->click('#scheme-picker-listbox [role="option"]:has-text("ATBM Pisano")')
        ->assertVisible('#confirm-dialog')
        ->click('#confirm-dialog-confirm')
        ->assertMissing('#confirm-dialog')
        ->assertSee('Proses Produksi ATBM')
        ->assertSeeIn('#scheme-picker-value', 'Tenun ATBM Pisano')
        ->assertNoJavaScriptErrors();
});

<?php

use App\Models\Boundary;
use App\Models\Scheme;
use App\Models\SustainabilityReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedConfirmDialogReport(): SustainabilityReport
{
    $scheme = Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    $boundary = Boundary::factory()->create([
        'scheme_id' => $scheme->id,
        'sort_order' => 1,
        'description' => 'Proses Produksi',
    ]);

    return SustainabilityReport::query()->create([
        'scheme_id' => $scheme->id,
        'boundary_id' => $boundary->id,
        'title' => 'Laporan Konfirmasi',
        'slug' => 'laporan-konfirmasi',
        'total_emission' => 0,
        'is_active' => true,
    ]);
}

function loginForConfirmDialogTest(): void
{
    User::factory()->create([
        'email' => 'confirm@example.com',
        'password' => bcrypt('password'),
    ]);

    visit('/admin/login')
        ->fill('email', 'confirm@example.com')
        ->fill('password', 'password')
        ->click('button:has-text("Masuk")')
        ->assertPathIs('/admin');
}

it('cancels report deletion from the dialog without deleting the report', function () {
    $report = seedConfirmDialogReport();
    loginForConfirmDialogTest();

    $page = visit('/admin/reports/'.$report->id)
        ->assertMissing('#confirm-dialog')
        ->click('button:has-text("Hapus laporan")')
        ->assertVisible('#confirm-dialog')
        ->assertSeeIn('#confirm-dialog-title', 'Hapus laporan ini?')
        ->assertScript('document.activeElement.id', 'confirm-dialog-cancel')
        ->click('#confirm-dialog-cancel')
        ->assertMissing('#confirm-dialog')
        ->assertNoJavaScriptErrors();

    expect(SustainabilityReport::find($report->id))->not->toBeNull();
});

it('dismisses report deletion with escape without deleting the report', function () {
    $report = seedConfirmDialogReport();
    loginForConfirmDialogTest();

    $page = visit('/admin/reports/'.$report->id)
        ->click('button:has-text("Hapus laporan")')
        ->assertVisible('#confirm-dialog');

    $page->script("window.dispatchEvent(new KeyboardEvent('keydown', {key: 'Escape', bubbles: true, cancelable: true}))");

    $page->assertMissing('#confirm-dialog')
        ->assertNoJavaScriptErrors();

    expect(SustainabilityReport::find($report->id))->not->toBeNull();
});

it('deletes the report after confirmation', function () {
    $report = seedConfirmDialogReport();
    loginForConfirmDialogTest();

    visit('/admin/reports/'.$report->id)
        ->click('button:has-text("Hapus laporan")')
        ->assertVisible('#confirm-dialog')
        ->click('#confirm-dialog-confirm')
        ->assertPathIs('/admin/reports')
        ->assertSee('Laporan berhasil dihapus.')
        ->assertNoJavaScriptErrors();

    expect(SustainabilityReport::find($report->id))->toBeNull();
});

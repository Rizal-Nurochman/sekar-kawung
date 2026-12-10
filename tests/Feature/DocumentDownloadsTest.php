<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
});

function adminDocumentDisk(): void
{
    Storage::disk('local')->put('documents/inventarisasi.xlsx', 'xlsx-template-bytes');
    Storage::disk('local')->put('documents/buku-panduan-admin.pdf', 'pdf-guide-bytes');
}

it('redirects guests from both document downloads to login', function (string $prefix, string $document) {
    adminDocumentDisk();

    $response = $this->get(route("$prefix.documents.download", $document));

    $response->assertRedirectToRoute('admin.login');
})->with([
    ['admin', 'inventarisasi'],
    ['admin', 'buku-panduan'],
    ['superadmin', 'inventarisasi'],
    ['superadmin', 'buku-panduan'],
]);

it('downloads both documents for an admin', function (string $document, string $type, string $filename) {
    adminDocumentDisk();

    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)
        ->get(route('admin.documents.download', $document))
        ->assertOk()
        ->assertHeader('content-type', $type)
        ->assertHeader('content-disposition', 'attachment; filename='.$filename);

    expect($response->streamedContent())->toBe(
        Storage::disk('local')->get('documents/'.$filename),
    );
})->with([
    ['inventarisasi', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'inventarisasi.xlsx'],
    ['buku-panduan', 'application/pdf', 'buku-panduan-admin.pdf'],
]);

it('downloads both documents for a superadmin', function (string $document, string $type, string $filename) {
    adminDocumentDisk();

    $superadmin = User::factory()->superadmin()->create();

    $response = $this->actingAs($superadmin)
        ->get(route('superadmin.documents.download', $document))
        ->assertOk()
        ->assertHeader('content-type', $type)
        ->assertHeader('content-disposition', 'attachment; filename='.$filename);

    expect($response->streamedContent())->toBe(
        Storage::disk('local')->get('documents/'.$filename),
    );
})->with([
    ['inventarisasi', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'inventarisasi.xlsx'],
    ['buku-panduan', 'application/pdf', 'buku-panduan-admin.pdf'],
]);

it('returns 404 for a superadmin on admin-only routes', function (string $document) {
    adminDocumentDisk();

    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin)
        ->get(route('admin.documents.download', $document))
        ->assertNotFound();
})->with([
    ['inventarisasi'],
    ['buku-panduan'],
]);

it('returns 404 for an admin on superadmin-only routes', function (string $document) {
    adminDocumentDisk();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('superadmin.documents.download', $document))
        ->assertNotFound();
})->with([
    ['inventarisasi'],
    ['buku-panduan'],
]);

it('returns 404 for an unknown document key', function () {
    adminDocumentDisk();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/documents/rahasia')
        ->assertNotFound();
});

it('shows both downloads in the admin sidebar footer', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Inventarisasi (.xlsx)')
        ->assertSeeInOrder([
            'Inventarisasi (.xlsx)',
            'Buku Panduan',
        ])
        ->assertSee('href="'.route('admin.documents.download', 'inventarisasi').'"', false)
        ->assertSee('href="'.route('admin.documents.download', 'buku-panduan').'"', false);
});

it('shows both downloads in the superadmin sidebar footer', function () {
    $superadmin = User::factory()->superadmin()->create();

    $this->actingAs($superadmin)
        ->get(route('superadmin.dashboard'))
        ->assertOk()
        ->assertSee('Inventarisasi (.xlsx)')
        ->assertSeeInOrder([
            'Inventarisasi (.xlsx)',
            'Buku Panduan',
        ])
        ->assertSee('href="'.route('superadmin.documents.download', 'inventarisasi').'"', false)
        ->assertSee('href="'.route('superadmin.documents.download', 'buku-panduan').'"', false);
});

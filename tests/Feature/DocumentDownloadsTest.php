<?php

use App\Http\Controllers\Documents\DocumentDownloadController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
});

function adminDocumentDisk(): array
{
    $documents = [];

    foreach (DocumentDownloadController::DOCUMENTS as $key => $definition) {
        $contents = $key === 'inventarisasi' ? 'xlsx-template-bytes' : 'pdf-guide-bytes';
        Storage::disk('local')->put($definition['path'], $contents);
        $documents[$key] = $contents;
    }

    return $documents;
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

it('downloads both documents for an admin', function (string $document, string $type, string $extension) {
    $documents = adminDocumentDisk();

    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)
        ->get(route('admin.documents.download', $document))
        ->assertOk()
        ->assertHeader('content-type', $type);

    expect($response->headers->get('content-disposition'))
        ->toStartWith('attachment;')
        ->toContain($extension);
    expect($response->streamedContent())->toBe($documents[$document]);
})->with([
    ['inventarisasi', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', '.xlsx'],
    ['buku-panduan', 'application/pdf', '.pdf'],
]);

it('downloads both documents for a superadmin', function (string $document, string $type, string $extension) {
    $documents = adminDocumentDisk();

    $superadmin = User::factory()->superadmin()->create();

    $response = $this->actingAs($superadmin)
        ->get(route('superadmin.documents.download', $document))
        ->assertOk()
        ->assertHeader('content-type', $type);

    expect($response->headers->get('content-disposition'))
        ->toStartWith('attachment;')
        ->toContain($extension);
    expect($response->streamedContent())->toBe($documents[$document]);
})->with([
    ['inventarisasi', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', '.xlsx'],
    ['buku-panduan', 'application/pdf', '.pdf'],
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

it('renders both downloads twice for an admin so they are reachable on mobile', function () {
    $admin = User::factory()->admin()->create();

    $html = $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->getContent();

    expect(substr_count($html, 'href="'.route('admin.documents.download', 'inventarisasi').'"'))->toBe(2)
        ->and(substr_count($html, 'href="'.route('admin.documents.download', 'buku-panduan').'"'))->toBe(2);
});

it('renders both downloads twice for a superadmin so they are reachable on mobile', function () {
    $superadmin = User::factory()->superadmin()->create();

    $html = $this->actingAs($superadmin)
        ->get(route('superadmin.dashboard'))
        ->assertOk()
        ->getContent();

    expect(substr_count($html, 'href="'.route('superadmin.documents.download', 'inventarisasi').'"'))->toBe(2)
        ->and(substr_count($html, 'href="'.route('superadmin.documents.download', 'buku-panduan').'"'))->toBe(2);
});

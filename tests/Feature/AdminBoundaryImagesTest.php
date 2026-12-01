<?php

use App\Actions\Admin\UpdateBoundaryImage;
use App\Models\Boundary;
use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

it('redirects guests from boundary image management endpoints', function (): void {
    $boundary = Boundary::factory()->create();

    $this->get(route('admin.boundary-images.index'))->assertRedirect('/admin/login');
    $this->put(route('admin.boundary-images.update', $boundary))->assertRedirect('/admin/login');
    $this->delete(route('admin.boundary-images.destroy', $boundary))->assertRedirect('/admin/login');
});

it('renders the boundary image workspace for authenticated admins', function (): void {
    $this->actingAs($this->user);
    $scheme = Scheme::factory()->create(['description' => 'Skema Kapas']);
    Boundary::factory()->count(4)->create(['scheme_id' => $scheme->id]);

    $this->get(route('admin.boundary-images.index'))
        ->assertOk()
        ->assertSee('Gambar')
        ->assertSee('Pilih gambar', false)
        // Simpan is x-show bound (hanya muncul setelah file dipilih) - check via raw HTML presence
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('x-data="boundaryImageRow', false);
});

it('stores an image for a boundary', function (): void {
    Storage::fake('public');
    $this->actingAs($this->user);

    $boundary = Boundary::factory()->create(['image_path' => null]);

    $file = UploadedFile::fake()->image('gedog.jpg', 200, 200);

    $this->put(route('admin.boundary-images.update', $boundary), [
        'image_'.$boundary->id => $file,
    ])->assertRedirect(route('admin.boundary-images.index'));

    expect($boundary->refresh()->image_path)->toStartWith('boundaries/');
    Storage::disk('public')->assertExists($boundary->refresh()->image_path);
});

it('does not persist an image when filesystem storage fails', function (): void {
    $boundary = Boundary::factory()->create(['image_path' => null]);
    $image = Mockery::mock(UploadedFile::class);
    $image->shouldReceive('storePublicly')
        ->once()
        ->with('boundaries', 'public')
        ->andReturn(false);

    expect(fn () => app(UpdateBoundaryImage::class)->handle($boundary, $image))
        ->toThrow(RuntimeException::class, 'Gambar gagal disimpan. Coba lagi.');

    expect($boundary->refresh()->image_path)->toBeNull();
});

it('rejects non-image and oversized uploads without changing persisted state', function (): void {
    Storage::fake('public');
    $this->actingAs($this->user);

    $boundary = Boundary::factory()->create(['image_path' => null]);

    $this->put(route('admin.boundary-images.update', $boundary), [
        'image_'.$boundary->id => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors('image_'.$boundary->id);

    expect($boundary->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertEmpty();

    $this->put(route('admin.boundary-images.update', $boundary), [
        'image_'.$boundary->id => UploadedFile::fake()->create('icon.svg', 10, 'image/svg+xml'),
    ])->assertSessionHasErrors('image_'.$boundary->id);

    expect($boundary->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertEmpty();

    $this->put(route('admin.boundary-images.update', $boundary), [
        'image_'.$boundary->id => UploadedFile::fake()->image('huge.jpg')->size(9000),
    ])->assertSessionHasErrors('image_'.$boundary->id);

    expect($boundary->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertEmpty();
});

it('replaces an existing image and removes the old file', function (): void {
    Storage::fake('public');
    $this->actingAs($this->user);

    $first = UploadedFile::fake()->image('first.jpg');
    $boundary = Boundary::factory()->create();
    $boundary->image_path = $first->storePublicly('boundaries', 'public');
    $boundary->save();

    $oldPath = $boundary->refresh()->image_path;
    Storage::disk('public')->assertExists($oldPath);

    $second = UploadedFile::fake()->image('second.png');

    $this->put(route('admin.boundary-images.update', $boundary), [
        'image_'.$boundary->id => $second,
    ])->assertRedirect(route('admin.boundary-images.index'));

    $newPath = $boundary->refresh()->image_path;
    expect($newPath)->not()->toBe($oldPath);

    Storage::disk('public')->assertExists($newPath);
    Storage::disk('public')->assertMissing($oldPath);
});

it('removes an image through the dedicated destroy endpoint', function (): void {
    Storage::fake('public');
    $this->actingAs($this->user);

    $file = UploadedFile::fake()->image('to-delete.webp');
    $storedPath = $file->storePublicly('boundaries', 'public');
    $boundary = Boundary::factory()->create(['image_path' => $storedPath]);

    Storage::disk('public')->assertExists($storedPath);

    $this->delete(route('admin.boundary-images.destroy', $boundary))
        ->assertRedirect(route('admin.boundary-images.index'));

    expect($boundary->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($storedPath);
});

it('removes an image by sending remove_image on the update endpoint', function (): void {
    Storage::fake('public');
    $this->actingAs($this->user);

    $file = UploadedFile::fake()->image('flag.webp');
    $storedPath = $file->storePublicly('boundaries', 'public');
    $boundary = Boundary::factory()->create(['image_path' => $storedPath]);

    $this->put(route('admin.boundary-images.update', $boundary), [
        'remove_image' => true,
    ])->assertRedirect(route('admin.boundary-images.index'));

    expect($boundary->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($storedPath);
});

it('deletes the file when the boundary itself is removed', function (): void {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('orphan.jpg');
    $storedPath = $file->storePublicly('boundaries', 'public');
    $boundary = Boundary::factory()->create(['image_path' => $storedPath]);

    Storage::disk('public')->assertExists($storedPath);

    $boundary->delete();

    Storage::disk('public')->assertMissing($storedPath);
});

it('exposes the navigation order with gambar before kalkulator', function (): void {
    $this->actingAs($this->user);

    $response = $this->get(route('admin.dashboard'))->assertOk();
    $body = $response->getContent();

    $dashboardPos = mb_strpos($body, 'Dashboard');
    // Match the nav label exactly: "Gambar" next to calculator, not "Gambar Ruang Lingkup".
    $gambarPos = mb_strpos($body, '>Gambar<') !== false ? mb_strpos($body, '>Gambar<') : mb_strpos($body, 'Gambar');
    $kalkulatorPos = mb_strpos($body, 'Kalkulator');

    expect($gambarPos)->not()->toBeFalse()
        ->and($kalkulatorPos)->not()->toBeFalse()
        ->and($gambarPos)->toBeGreaterThan($dashboardPos ?? -1)
        ->and($gambarPos)->toBeLessThan($kalkulatorPos);
});

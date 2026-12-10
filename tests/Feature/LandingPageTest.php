<?php

use App\Models\Boundary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('renders the new landing view with boundary cards', function () {
    $this->seed();

    $this->get('/')->assertOk()
        ->assertViewIs('landing')
        ->assertViewHas('boundaryCards');
});

it('shows the hero copy, navigation, and calculator call to action', function () {
    $this->seed();

    $response = $this->get('/')->assertOk()
        ->assertSee('Kalkulator Jejak Karbon Produk Tekstil')
        ->assertSee('Menghitung emisi gas rumah kaca dan jejak karbon produk tekstil tradisional Indonesia untuk mendukung produksi yang lebih berkelanjutan.')
        ->assertSee('Mulai Kenali Jejak Karbon Anda.')
        ->assertSee('Mulai Menghitung');

    preg_match('~<section[^>]+aria-labelledby="landing-hero-heading"[^>]*>(.*?)</section>~s', $response->getContent(), $hero);

    expect($hero[1] ?? '')->toContain('Gekiori oleh Sekar Kawung', 'Kalkulator Jejak Karbon Produk Tekstil')
        ->toContain('href="'.route('calculator').'"', '>Mulai Kalkulator</a>')
        ->toContain('href="'.route('methodology').'"', '>Lihat Metodologi</a>');
});

it('does not leak old design components into the landing', function () {
    $this->seed();

    $this->get('/')->assertOk()
        ->assertDontSee('<x-old.', false)
        ->assertDontSee('x-data="catalog(', false)
        ->assertDontSee('x-data="productModal"', false);
});

it('renders four boundary cards from the database', function () {
    $this->seed();

    $response = $this->get('/')->assertOk();

    $cards = $response->viewData('boundaryCards');

    expect($cards)->toHaveCount(4);

    $this->get('/')->assertOk()
        ->assertSee('Ruang Lingkup Produksi')
        ->assertSee('Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban')
        ->assertSee('Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban')
        ->assertSee('Proses Produksi dari Biji Kapas Sampai Jadi Kain Tenun ATBM Pisano')
        ->assertSee('Proses dari Kain Tenun ATBM Pisano sampai Kain Batik Tenun ATBM Pisano')
        ->assertDontSee('From Seed to Tuban Gedog Batik Fabric')
        ->assertDontSee('From Seed to Pisano Handwoven Batik Fabric');
});

it('serves the methodology page with calculation examples', function () {
    $this->get('/methodology')->assertOk()
        ->assertSee('Memahami Emisi Karbon dan Jejak Produk')
        ->assertSee('Penggunaan Listrik')
        ->assertSee('Riset dan Referensi')
        ->assertDontSee('Segera Hadir');
});

it('shows each production boundary with its own scope on the about page', function () {
    $this->seed();

    $this->get('/about')->assertOk()
        ->assertSee('Empat Ruang Lingkup Produksi')
        ->assertSee('Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban')
        ->assertSee('Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban')
        ->assertDontSee('From Seed to Finished Fabric');
});

it('renders the about page without a broken image when no boundary image exists', function () {
    $this->seed();

    $this->get('/about')->assertOk()
        ->assertSee('Empat Ruang Lingkup Produksi')
        ->assertSee('Gambar belum tersedia untuk')
        ->assertDontSee('storage/boundaries/');
});

it('renders a boundary image on the about page when it is set', function () {
    Storage::fake('public');
    $this->seed();

    $file = UploadedFile::fake()->image('gedog-tuban.jpg');
    $storedPath = $file->storePublicly('boundaries', 'public');

    $boundary = Boundary::query()->orderBy('id')->firstOrFail();
    $boundary->image_path = $storedPath;
    $boundary->save();

    $description = $boundary->description;

    $this->get('/about')->assertOk()
        ->assertSee('Empat Ruang Lingkup Produksi')
        ->assertSee($description)
        ->assertSee('/storage/boundaries/', false)
        ->assertSee('alt="'.e($description).'"', false);
});

it('serves the remaining separate routes', function () {
    $this->get('/calculator')->assertOk()->assertSee('Kalkulator Publik');
    $this->get('/about')->assertOk()->assertSee('Tentang');
});

it('links to the Sekar Kawung website after the calculator in both navigation menus', function () {
    $html = $this->get('/')->assertOk()->getContent();

    foreach (['Navigasi utama', 'Navigasi seluler'] as $label) {
        preg_match('~<nav\b[^>]*aria-label="'.$label.'"[^>]*>(.*?)</nav>~s', $html, $navigation);

        expect($navigation[1] ?? '')->toMatch('~>Kalkulator Publik</a>\s*<a href="https://sekarkawung\.com"[^>]*>Sekar Kawung</a>~');
    }
});

it('offers the visitor guide as a pdf download in both navigation menus and the footer', function () {
    $html = $this->get('/')->assertOk()->getContent();
    $guideUrl = preg_quote(asset('docs/buku-panduan-gekiori.pdf'), '~');

    foreach (['Navigasi utama', 'Navigasi seluler'] as $label) {
        preg_match('~<nav\b[^>]*aria-label="'.$label.'"[^>]*>(.*?)</nav>~s', $html, $navigation);

        expect($navigation[1] ?? '')->toMatch('~<a href="'.$guideUrl.'"\s+download\b~')
            ->toContain('Buku Panduan');
    }

    preg_match('~<footer[^>]*>(.*?)</footer>~s', $html, $footer);

    expect($footer[1] ?? '')->toMatch('~<a href="'.$guideUrl.'"\s+download\b~')
        ->toContain('Buku Panduan (PDF)');
});

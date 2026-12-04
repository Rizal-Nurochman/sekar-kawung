<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('preserves header and footer logo aspect ratio on mobile and keeps required attributes', function () {
    $this->seed();

    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<nav\b[^>]*aria-label="Navigasi utama"[^>]*>(.*?)<\/nav>/s', $html, $navigation);
    expect($navigation[1] ?? '')->toContain(
        'aria-label="Gekiori oleh Sekar Kawung — Beranda"',
        'navbar-gekiori-lockup.png',
        'width="1059"',
        'height="220"',
        'aspect-[1059/220]',
    )->not->toContain('gekiori-mark.png', 'nav-logo.png');

    // Header logo: must have explicit width/height attrs, object-contain and aspect guard
    // Do not assert Tailwind spacing/colors — only structural aspect contract.
    expect($html)->toContain('alt="Logo Sekar Kawung"');
    expect($html)->toContain('gekiori-mark.png', 'footer-logo.png')
        ->not->toContain('gekiori-sekar-kawung.png');
    expect($html)->toContain('width="1882"');
    expect($html)->toContain('height="836"');

    // The bug is that the logo loses ratio on mobile Safari.
    // The explicit aspect ratios and shrink-0 are layout,
    // not pure decorative spacing. Asserting their presence is a structural regression guard.
    expect($html)->toContain('aspect-[1882/836]');
    expect($html)->toContain('shrink-0');
    expect($html)->toContain('object-contain');
    expect($html)->toContain('max-w-full');
});

it('shows partner credits before the footer only on the landing page', function () {
    $this->seed();

    $this->get('/')->assertOk()->assertSeeInOrder([
        'Credits:',
        'alt="Bestari Saintek"',
        'alt="Universitas Kristen Maranatha"',
        'alt="SITH ITB"',
        'alt="Universitas Airlangga"',
        'Sistem perhitungan karbon ini dikembangkan melalui pendanaan Hibah Bestari Saintek – Kemendiktisaintek Tahun 2026, hasil kerja sama antara Universitas Kristen Maranatha, SITH ITB, dan Universitas Airlangga.',
        '<footer ',
        'gekiori-mark.png',
        'footer-logo.png',
        'Hak Cipta Dilindungi Undang-Undang.',
    ], false);

    foreach (['/about', '/methodology', '/calculator'] as $page) {
        $this->get($page)->assertOk()->assertDontSee('id="credits-title"', false);
    }
});

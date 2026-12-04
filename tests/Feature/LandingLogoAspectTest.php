<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('preserves header and footer logo aspect ratio on mobile and keeps required attributes', function () {
    $this->seed();

    $html = $this->get('/')->assertOk()->getContent();

    // Header logo: must have explicit width/height attrs, object-contain and aspect guard
    // Do not assert Tailwind spacing/colors — only structural aspect contract.
    expect($html)->toContain('alt="Logo Sekar Kawung"');
    expect($html)->toContain('nav-logo.png');
    expect($html)->toContain('footer-logo.png');
    expect($html)->toContain('width="500"');
    expect($html)->toContain('height="222"');
    expect($html)->toContain('width="1882"');
    expect($html)->toContain('height="836"');

    // The bug is that the logo loses ratio on mobile Safari.
    // The fix adds aspect-[500/222] / aspect-[1882/836] and shrink-0 which are layout,
    // not pure decorative spacing. Asserting their presence is a structural regression guard.
    expect($html)->toContain('aspect-[500/222]');
    expect($html)->toContain('aspect-[1882/836]');
    expect($html)->toContain('shrink-0');
    expect($html)->toContain('object-contain');
    expect($html)->toContain('max-w-full');
});

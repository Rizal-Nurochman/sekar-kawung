@props([
    'title' => 'Kalkulator Jejak Karbon Produk Tekstil | Sekar Kawung',
    'description' => 'Hitung estimasi jejak karbon produk tekstil tenun Gedog Tuban dan ATBM Pisano berdasarkan data aktivitas, faktor emisi, dan ruang lingkup produksi.',
    'image' => null,
    'imageAlt' => 'Kalkulator jejak karbon produk tekstil Sekar Kawung',
    'type' => 'website',
    'noindex' => false,
    'breadcrumbs' => [],
    'structuredData' => [],
])

@php
    $pageUrl = url()->current();
    $siteUrl = url('/');
    $ogImage = $image ?: asset('images/landing/emissions-factory.png');
    $robots = $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large';
    $logoUrl = asset('images/landing/nav-logo.png');
    $organizationId = $siteUrl.'/#organization';
    $websiteId = $siteUrl.'/#website';

    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $organizationId,
            'name' => 'Sekar Kawung',
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
                'width' => 500,
                'height' => 222,
            ],
            'email' => 'sekarkawung@gmail.com',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Desa Kerek, Tuban',
                'addressRegion' => 'Jawa Timur',
                'addressCountry' => 'ID',
            ],
            'sameAs' => [
                'https://www.instagram.com/sekarkawung_id/',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $siteUrl,
            'name' => 'Sekar Kawung',
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => $organizationId],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $pageUrl.'/#webpage',
            'url' => $pageUrl,
            'name' => $title,
            'description' => $description,
            'inLanguage' => 'id-ID',
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $organizationId],
        ],
    ];

    if (! empty($breadcrumbs)) {
        $items = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Beranda',
                'item' => $siteUrl,
            ],
        ];

        foreach ($breadcrumbs as $index => $crumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 2,
                'name' => $crumb['name'] ?? '',
                'item' => $crumb['url'] ?? $pageUrl,
            ];
        }

        $jsonLd[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    foreach ($structuredData as $data) {
        $jsonLd[] = $data;
    }
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="theme-color" content="#003524">
    <link rel="canonical" href="{{ $pageUrl }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Sekar Kawung">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $imageAlt }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="{{ $imageAlt }}">
    <meta name="google-site-verification" content="1mkecxWLieAmtoz67w2J5Kteg6piTZb8tMPzLQTS3HE" />

    <script type="application/ld+json">
        @json($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
    </script>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col bg-foam-50 font-sans text-slate-800 antialiased selection:bg-pine-900 selection:text-white">

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-pine-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten
    </a>

    <div class="sticky top-3 z-40 bg-transparent px-4 sm:top-4 sm:px-6">
        <header x-data="navigation" class="relative mx-auto w-full max-w-[1200px]">
            <nav class="flex items-center justify-between rounded-full border border-white/65 bg-white/70 px-4 py-2 shadow-[0_10px_28px_0_rgba(0,53,36,0.16)] backdrop-blur-[14px] sm:px-6" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-1" aria-label="Gekiori dan Sekar Kawung — Beranda">
                    <img src="{{ asset('images/landing/gekiori-mark.png') }}" alt="" width="512" height="512" class="block size-9 shrink-0 object-contain sm:size-11" decoding="async">
                    <img src="{{ asset('images/landing/nav-logo.png') }}" alt="" width="500" height="222" class="block aspect-[500/222] h-10 w-auto max-w-full shrink-0 object-contain sm:h-12" decoding="async" fetchpriority="high">
                </a>

                <div class="hidden items-center gap-3 whitespace-nowrap text-base leading-6 text-pine-900 md:flex lg:gap-10">
                    <a href="{{ route('home') }}" class="tracking-normal transition-colors hover:text-sage-600 {{ request()->routeIs('home') ? 'font-bold' : 'font-normal' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="tracking-normal transition-colors hover:text-sage-600 {{ request()->routeIs('about') ? 'font-bold' : 'font-normal' }}">Tentang</a>
                    <a href="{{ route('methodology') }}" class="tracking-normal transition-colors hover:text-sage-600 {{ request()->routeIs('methodology') ? 'font-bold' : 'font-normal' }}">Metodologi</a>
                    <a href="{{ route('calculator') }}" class="tracking-normal transition-colors hover:text-sage-600 {{ request()->routeIs('calculator') ? 'font-bold' : 'font-normal' }}">Kalkulator Publik</a>
                    <a href="https://sekarkawung.com" class="tracking-normal transition-colors hover:text-sage-600">Sekar Kawung</a>
                </div>

                <div class="flex items-center md:hidden">
                    <button type="button" x-on:click="toggleNav()" x-bind:aria-expanded="navOpen" x-bind:aria-label="navOpen ? 'Tutup menu' : 'Buka menu'" aria-controls="landing-mobile-menu" class="flex size-10 items-center justify-center rounded-full text-pine-900">
                        <svg x-show="!navOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                        <svg x-show="navOpen" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </nav>

            <div id="landing-mobile-menu" x-bind:class="{ hidden: !navOpen }" class="absolute inset-x-0 top-full mt-2 hidden md:hidden">
                <nav class="mt-2 space-y-1 rounded-3xl border border-white/65 bg-white/95 px-4 py-4 shadow-lg backdrop-blur-[14px]" aria-label="Navigasi seluler" x-on:click="closeNav()">
                    <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2 text-base font-medium text-pine-900 hover:bg-mist-100">Beranda</a>
                    <a href="{{ route('about') }}" class="block rounded-xl px-3 py-2 text-base text-pine-900 hover:bg-mist-100">Tentang</a>
                    <a href="{{ route('methodology') }}" class="block rounded-xl px-3 py-2 text-base text-pine-900 hover:bg-mist-100">Metodologi</a>
                    <a href="{{ route('calculator') }}" class="block rounded-xl px-3 py-2 text-base text-pine-900 hover:bg-mist-100">Kalkulator Publik</a>
                    <a href="https://sekarkawung.com" class="block rounded-xl px-3 py-2 text-base text-pine-900 hover:bg-mist-100">Sekar Kawung</a>
                </nav>
            </div>
        </header>
    </div>

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <section aria-labelledby="credits-title" class="bg-white px-4 py-12 text-center text-pine-900 sm:px-6 sm:py-16">
        <h2 id="credits-title" class="text-2xl font-bold sm:text-3xl">Credits:</h2>

        <ul class="mx-auto mt-4 grid max-w-lg grid-cols-[2.3fr_1fr_1.65fr_1fr] items-center gap-3 sm:gap-6">
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/bestari-saintek.png') }}" alt="Bestari Saintek" width="199" height="72" class="h-auto max-h-12 w-full object-contain sm:max-h-16" decoding="async" loading="lazy">
            </li>
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/universitas-kristen-maranatha.png') }}" alt="Universitas Kristen Maranatha" width="86" height="86" class="h-auto max-h-12 w-full object-contain sm:max-h-16" decoding="async" loading="lazy">
            </li>
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/sith-itb.png') }}" alt="SITH ITB" width="142" height="86" class="h-auto max-h-12 w-full object-contain sm:max-h-16" decoding="async" loading="lazy">
            </li>
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/universitas-airlangga.png') }}" alt="Universitas Airlangga" width="86" height="86" class="h-auto max-h-12 w-full object-contain sm:max-h-16" decoding="async" loading="lazy">
            </li>
        </ul>

        <p class="mx-auto mt-4 max-w-[68ch] text-sm leading-6 text-ink-soft">
            Sistem perhitungan karbon ini dikembangkan melalui pendanaan Hibah Bestari Saintek – Kemendiktisaintek Tahun 2026, hasil kerja sama antara Universitas Kristen Maranatha, SITH ITB, dan Universitas Airlangga.
        </p>
    </section>

    <footer class="bg-pine-900 text-white">
        <div class="mx-auto w-full max-w-300 px-4 pb-12 pt-16 sm:px-6 lg:px-0">
            <div class="flex flex-col gap-12 lg:flex-row lg:gap-12">
                <div class="flex-1">
                    <div class="flex max-w-full items-center gap-2">
                        <img src="{{ asset('images/landing/gekiori-mark.png') }}" alt="Logo Gekiori" width="512" height="512" class="block size-12 shrink-0 object-contain" decoding="async" loading="lazy">
                        <img src="{{ asset('images/landing/footer-logo.png') }}" alt="Logo Sekar Kawung" width="1882" height="836" class="block aspect-[1882/836] h-12 w-auto max-w-full shrink-0 object-contain" decoding="async" loading="lazy">
                    </div>
                    <p class="mt-4 max-w-[360px] text-[15px] leading-6 text-sage-muted">
                        Inovasi katalog dan alat kalkulasi karbon terkini untuk percepatan industri tekstil hijau yang ramah lingkungan.
                    </p>
                </div>

                <div class="w-full sm:w-40">
                    <h2 class="text-sm font-semibold tracking-normal text-sage-pale">Navigasi</h2>
                    <ul class="mt-4 space-y-3 text-[15px] leading-6 tracking-normal text-footer-link">
                        <li><a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="transition-colors hover:text-white">Tentang</a></li>
                        <li><a href="{{ route('methodology') }}" class="transition-colors hover:text-white">Metodologi</a></li>
                        <li><a href="{{ route('calculator') }}" class="transition-colors hover:text-white">Kalkulator Publik</a></li>
                    </ul>
                </div>

                <div class="w-full sm:w-70">
                    <h2 class="text-sm font-semibold tracking-normal text-sage-pale">Kontak</h2>
                    <ul class="mt-4 space-y-4 text-[15px] leading-6 tracking-normal text-footer-link">
                        <li class="flex items-center gap-3">
                            <x-fas-envelope class="h-5 w-5 shrink-0" />
                            <span>info@sekarkawung.com</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-fas-phone class="h-5 w-5 shrink-0" />
                            <span>+62 859-5634-1505</span>
                        </li>
                        <li class="flex gap-3">
                            <x-fas-location-dot class="h-5 w-5 shrink-0" />
                            <span class="text-[14px]">Gg. Narada No. 9A, Santren, Caturtunggal, Depok, Sleman Regency, Special Region of Yogyakarta 55281</span>
                        </li>
                    </ul>
                </div>

                <div class="w-full sm:w-55">
                    <h2 class="text-sm font-semibold tracking-normal text-sage-pale">Ikuti Kami</h2>
                    <ul class="mt-4 space-y-4 text-[15px] leading-6 tracking-normal text-footer-link">
                        <li>
                            <a href="https://www.instagram.com/sekarkawung_id/" class="flex items-center gap-3">
                                <x-fab-instagram class="h-5 w-5 shrink-0" />
                                <span>@sekarkawung_id</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://id.linkedin.com/company/yayasan-sekar-kawung" class="flex items-center gap-3">
                                <x-fab-linkedin-in class="h-5 w-5 shrink-0" />
                                <span>Sekar Kawung Foundation</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/Sekarkawung.id/" class="flex items-center gap-3">
                                <x-fab-facebook-f class="h-5 w-5 shrink-0" />
                                <span>Sekar Kawung</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-white/25 pt-6 text-center text-xs font-medium leading-5 tracking-normal text-sage-muted">
                <p>&copy; {{ date('Y') }} Sekar Kawung - Material Berkelanjutan. Hak Cipta Dilindungi Undang-Undang.</p>
            </div>
        </div>
    </footer>

    <x-confirm-dialog />

    {{ $scripts ?? '' }}
</body>
</html>

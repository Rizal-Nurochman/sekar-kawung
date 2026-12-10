@props([
    'title' => 'Superadmin - Sekar Kawung',
    'heading' => null,
    'subheading' => null,
])

@php
    $navigation = [
        'Struktur' => [
            ['label' => 'Dashboard', 'route' => 'superadmin.dashboard', 'active' => 'superadmin.dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Skema', 'route' => 'superadmin.schemes.index', 'active' => 'superadmin.schemes.*', 'icon' => 'layers'],
        ],
        'Referensi' => [
            ['label' => 'Satuan', 'route' => 'superadmin.activity-units.index', 'active' => 'superadmin.activity-units.*', 'icon' => 'ruler'],
            ['label' => 'Faktor emisi', 'route' => 'superadmin.emission-factors.index', 'active' => 'superadmin.emission-factors.*', 'icon' => 'flask-conical'],
            ['label' => 'Sumber', 'route' => 'superadmin.sources.index', 'active' => 'superadmin.sources.*', 'icon' => 'book-open'],
            ['label' => 'Opsi', 'route' => 'superadmin.options.index', 'active' => 'superadmin.options.*', 'icon' => 'circle-dot'],
        ],
    ];

    $navItems = collect($navigation)->flatten(1);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body class="min-h-screen bg-[#FCFDFB] font-sans text-[#0E1A13] antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-control focus:bg-pine-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">Langsung ke konten</a>
    <div class="flex min-h-screen">
        <aside class="sticky top-0 hidden h-dvh w-56 shrink-0 flex-col bg-pine-900 lg:flex" aria-label="Navigasi superadmin">
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-2.5 px-4 pb-5 pt-6">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-control bg-white/10 text-[12px] font-bold tracking-tight text-white">SK</span>
                <span class="min-w-0">
                    <span class="block text-[13.5px] font-semibold leading-4 tracking-tight text-white">Sekar Kawung</span>
                    <span class="block text-[10.5px] leading-4 text-sage-muted/80">superadmin</span>
                </span>
            </a>
            <nav class="flex-1 overflow-y-auto px-2.5" aria-label="Menu superadmin">
                @foreach ($navigation as $group => $items)
                    <div @class(['mb-5' => ! $loop->last])>
                        <p class="px-2 pb-1.5 text-[10px] font-medium tracking-wide text-sage-muted/60">{{ $group }}</p>
                        <ul class="space-y-0.5">
                            @foreach ($items as $item)
                                @php($isActive = request()->routeIs($item['active']))
                                <li>
                                    <a href="{{ route($item['route']) }}" @if($isActive) aria-current="page" @endif @class(['relative flex items-center gap-2 rounded-[0.5rem] px-2 py-1.5 text-[13px] font-medium transition-colors','bg-white/[0.08] text-white' => $isActive,'text-footer-link/80 hover:bg-white/[0.05] hover:text-white' => ! $isActive])>
                                        @if($isActive)<span class="absolute inset-y-1.5 left-0 w-0.5 rounded-full bg-sage-pale" aria-hidden="true"></span>@endif
                                        <x-dynamic-component :component="'lucide-'.$item['icon']" @class(['size-4 shrink-0','text-sage-pale' => $isActive,'text-sage-muted/60' => ! $isActive]) />
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
            <div class="border-t border-white/[0.08] p-2.5">
                <div class="space-y-0.5 px-1 pb-2" aria-label="Unduhan dokumen">
                    <a href="{{ route('superadmin.documents.download', 'inventarisasi') }}" class="flex items-center gap-2 rounded-control px-2 py-1.5 text-[13px] font-medium text-footer-link/80 transition-colors hover:bg-white/[0.05] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage-pale">
                        <x-lucide-file-spreadsheet class="size-4 shrink-0 text-sage-muted/60" aria-hidden="true" />
                        Inventarisasi (.xlsx)
                    </a>
                    <a href="{{ route('superadmin.documents.download', 'buku-panduan') }}" class="flex items-center gap-2 rounded-control px-2 py-1.5 text-[13px] font-medium text-footer-link/80 transition-colors hover:bg-white/[0.05] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage-pale">
                        <x-lucide-book-open class="size-4 shrink-0 text-sage-muted/60" aria-hidden="true" />
                        Buku Panduan (.pdf)
                    </a>
                </div>
                <div class="flex items-center gap-2 rounded-control px-2 py-1.5">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-white/10 text-[11px] font-semibold text-white">{{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'A',0,1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[12px] font-medium leading-4 text-white">{{ auth()->user()?->name }}</p>
                        <p class="truncate text-[10.5px] leading-3 text-sage-muted/70">{{ auth()->user()?->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="flex size-7 items-center justify-center rounded-control text-sage-muted/70 hover:bg-white/10 hover:text-white" aria-label="Keluar"><x-lucide-log-out class="size-4" /></button></form>
                </div>
            </div>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-line/80 bg-[#FCFDFB]/90 backdrop-blur">
                <div class="mx-auto w-full max-w-[1120px]">
                    <div class="flex h-12 items-center gap-2 px-4 sm:px-6 lg:hidden">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-control bg-pine-900 text-[10px] font-bold text-white">SK</span>
                        <span class="text-[13px] font-semibold tracking-tight text-pine-900">Sekar Kawung</span>
                        <div class="ml-auto flex items-center gap-1.5">
                            <span class="flex size-6 items-center justify-center rounded-full bg-pine-900/[0.08] text-[10px] font-semibold text-pine-900">{{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'A',0,1)) }}</span>
                            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="flex size-7 items-center justify-center rounded-control text-ink-muted hover:bg-line hover:text-pine-900" aria-label="Keluar"><x-lucide-log-out class="size-4" /></button></form>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-end justify-between gap-x-4 gap-y-2 px-4 pb-3 pt-3 sm:px-6 lg:px-6 lg:pt-5">
                        <div class="min-w-0">
                            @isset($breadcrumbs)<nav aria-label="Breadcrumb" class="mb-1 flex flex-wrap items-center gap-1 text-[11.5px] text-ink-muted">{{ $breadcrumbs }}</nav>@endisset
                            <h1 class="max-w-[40ch] truncate text-[19px] font-semibold leading-6 tracking-tight text-pine-900">{{ $heading ?? $title }}</h1>
                            @isset($subheading)<p class="mt-1 max-w-[64ch] truncate text-[12.5px] leading-5 text-ink-muted">{{ $subheading }}</p>@endisset
                        </div>
                        @isset($actions)<div class="flex w-full flex-wrap items-center gap-1.5 sm:w-auto">{{ $actions }}</div>@endisset
                    </div>
                    <nav class="relative flex gap-5 overflow-x-auto px-4 pb-0 sm:px-6 lg:hidden [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="Menu seluler">
                        @foreach ($navItems as $item)
                            @php($isActive=request()->routeIs($item['active']))
                            <a href="{{ route($item['route']) }}" @if($isActive) aria-current="page" @endif @class(['flex shrink-0 items-center gap-1.5 border-b-2 py-2.5 text-[13px] font-medium transition-colors','border-pine-900 text-pine-900' => $isActive,'border-transparent text-ink-muted' => ! $isActive])><x-dynamic-component :component="'lucide-'.$item['icon']" class="size-4" />{{ $item['label'] }}</a>
                        @endforeach
                        <span class="pointer-events-none absolute bottom-0 right-0 top-0 w-8 bg-gradient-to-l from-[#FCFDFB] to-transparent lg:hidden" aria-hidden="true"></span>
                    </nav>
                </div>
            </header>
            <main id="main" class="mx-auto w-full max-w-[1120px] flex-1 px-4 py-5 sm:px-6 lg:py-7">
                <div class="mb-4 flex flex-wrap gap-2 lg:hidden" aria-label="Unduhan dokumen">
                    <a href="{{ route('superadmin.documents.download', 'inventarisasi') }}" class="flex items-center gap-1.5 rounded-full border border-line bg-white px-3 py-1.5 text-[13px] font-medium text-pine-900 transition-colors hover:bg-mist-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-900"><x-lucide-file-spreadsheet class="size-4 shrink-0 text-sage-600" aria-hidden="true" />Inventarisasi (.xlsx)</a>
                    <a href="{{ route('superadmin.documents.download', 'buku-panduan') }}" class="flex items-center gap-1.5 rounded-full border border-line bg-white px-3 py-1.5 text-[13px] font-medium text-pine-900 transition-colors hover:bg-mist-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-900"><x-lucide-book-open class="size-4 shrink-0 text-sage-600" aria-hidden="true" />Buku Panduan (.pdf)</a>
                </div>
                @if(session('status'))
                    <div class="mb-4 flex items-start gap-2 rounded-control border border-line bg-white px-3 py-2.5" role="status"><x-lucide-check class="mt-0.5 size-4 text-sage-600" /><p class="text-[13px] leading-5 text-pine-900">{{ session('status') }}</p></div>
                @endif
                @if($errors->has('general'))
                    <div class="mb-4 flex items-start gap-2 rounded-control border border-red-200 bg-red-50/60 px-3 py-2.5" role="alert"><x-lucide-circle-alert class="mt-0.5 size-4 text-red-700" /><p class="text-[13px] leading-5 text-red-800">{{ $errors->first('general') }}</p></div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-confirm-dialog />

    {{ $scripts ?? '' }}
</body>
</html>

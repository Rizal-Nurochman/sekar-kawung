<x-landing.layouts.app
    title="Tentang Sekar Kawung | Memahami Jejak di Balik Setiap Kain"
    description="Pelajari bagaimana Sekar Kawung menjelaskan batas produksi tekstil, data aktivitas, faktor emisi, dan jejak karbon produk."
>
    <div class="-mt-[84px] bg-white pt-[84px] sm:-mt-[92px] sm:pt-[92px]">
        <section class="mx-auto grid w-full max-w-[1200px] items-center gap-10 px-4 pb-20 pt-14 text-pine-900 sm:px-6 lg:grid-cols-[minmax(0,688px)_minmax(0,448px)] lg:gap-16 lg:px-0 lg:pb-24 lg:pt-[88px]" aria-labelledby="about-heading">
            <div>
                <p class="text-base font-bold leading-6 tracking-[0.08em]">TENTANG SEKAR KAWUNG</p>
                <h1 id="about-heading" class="mt-6 max-w-[688px] text-4xl font-bold leading-tight tracking-[-0.02em] sm:text-5xl sm:leading-[1.2]">
                    Mendukung Produksi Tekstil yang Berkelanjutan
                </h1>
                <div class="mt-6 space-y-[18px] text-base leading-[30px] lg:text-justify">
                    <p>Sekar Kawung merupakan platform kalkulator jejak karbon milik <strong>Yayasan Sekar Kawung</strong> yang dirancang untuk membantu pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) tekstil di Indonesia menilai kinerja lingkungan produk mereka. Platform ini menyediakan sarana untuk memperkirakan emisi gas rumah kaca yang terkait dengan aktivitas produksi tekstil dalam batas sistem yang telah ditetapkan.</p>
                    <p>Informasi yang dihasilkan dapat digunakan untuk mengidentifikasi tahapan produksi dengan kontribusi emisi terbesar serta menemukan peluang efisiensi penggunaan bahan baku, energi, air, dan sumber daya lainnya. Hasilnya diharapkan dapat menjadi bahan pertimbangan dalam pengambilan keputusan dan mendorong produksi tekstil yang lebih berkelanjutan.</p>
                </div>
            </div>
            <img
                src="https://res.cloudinary.com/ym6a6a9q/image/upload/c_scale,w_448/f_auto/q_auto/v1796053161/1e09acb1-e979-4cc0-b3c0-ee6e6ad807a5.png"
                srcset="
                    https://res.cloudinary.com/ym6a6a9q/image/upload/c_scale,w_320/f_auto/q_auto/v1796053161/1e09acb1-e979-4cc0-b3c0-ee6e6ad807a5.png 320w,
                    https://res.cloudinary.com/ym6a6a9q/image/upload/c_scale,w_448/f_auto/q_auto/v1796053161/1e09acb1-e979-4cc0-b3c0-ee6e6ad807a5.png 448w,
                    https://res.cloudinary.com/ym6a6a9q/image/upload/c_scale,w_896/f_auto/q_auto/v1796053161/1e09acb1-e979-4cc0-b3c0-ee6e6ad807a5.png 896w
                "
                sizes="(max-width: 448px) 100vw, 448px"
                alt="Perajin tekstil tradisional sedang memintal kapas menggunakan alat pemintal kayu"
                width="448"
                height="448"
                class="mx-auto h-auto w-full max-w-[448px] aspect-square rounded-full object-cover"
                fetchpriority="high"
            >
        </section>
    </div>

    <section class="bg-mist-100 py-8 text-pine-900" aria-labelledby="report-heading">
        <div class="mx-auto grid w-full max-w-[1200px] gap-10 px-4 sm:px-6 lg:grid-cols-[600px_520px] lg:gap-20 lg:px-0">
            <div class="space-y-6">
                <h2 id="report-heading" class="text-3xl font-bold leading-tight tracking-[-0.02em] sm:text-[40px] sm:leading-[48px]">Apa Itu Laporan Jejak Karbon Produk?</h2>
                <p class="text-base leading-[30px] lg:text-justify">Laporan Jejak Karbon Produk (Product Carbon Footprint/PCF Report) menyajikan estimasi total emisi gas rumah kaca (GRK) yang terkait dengan suatu produk tekstil berdasarkan batas sistem dan metode perhitungan yang telah ditetapkan.</p>
                <p class="text-base leading-[30px] lg:text-justify">Hasil perhitungan dinyatakan dalam satuan ekuivalen karbon dioksida (CO₂e). Laporan ini membantu pengguna memahami besarnya jejak karbon produk, mengenali sumber emisi utama, serta mengevaluasi peluang pengurangan emisi dalam proses produksi.</p>
            </div>
            <div>
                <h3 class="text-2xl font-bold leading-8">Cakupan Laporan</h3>
                <ul class="mt-6 space-y-4 text-base leading-[30px]">
                    <li class="flex gap-[14px]"><span aria-hidden="true">1.</span><span>Deskripsi produk dan jumlah produk yang dinilai.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">2.</span><span>Batas sistem dan tahapan produksi yang diperhitungkan.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">3.</span><span>Data aktivitas dan faktor emisi yang digunakan.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">4.</span><span>Total estimasi emisi GRK dan rincian kontribusi setiap aktivitas.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">5.</span><span>Sumber data, asumsi, dan keterbatasan perhitungan.</span></li>
                </ul>
                <p class="mt-6 text-sm italic leading-6">Emisi per unit produk ditampilkan apabila jumlah produk dan satuan yang digunakan telah ditetapkan dengan jelas.</p>
            </div>
        </div>
    </section>

    <section class="bg-white pb-20 pt-8 text-pine-900" aria-labelledby="boundaries-heading" x-data="aboutReport(@js($reportModalData))">
        <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-0">
            <h2 id="boundaries-heading" class="text-3xl font-bold leading-tight tracking-[-0.02em] sm:text-[40px] sm:leading-[48px]">{{ count($boundaries) === 4 ? 'Empat Ruang Lingkup Produksi' : 'Ruang Lingkup Produksi' }}</h2>
            <p class="mt-5 text-base leading-[30px]">Ruang lingkup produksi menentukan kegiatan mana yang disertakan dalam perhitungan jejak karbon serta di mana penilaian dimulai dan berakhir. Setiap ruang lingkup memiliki rangkaian kegiatannya sendiri.</p>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                @foreach ($boundaries as $boundary)
                    <article class="flex min-h-[560px] flex-col overflow-hidden rounded-2xl border border-pine-900 bg-mist-100">
                        @if (! empty($boundary['image_url']))
                            <div class="aspect-[4/3] w-full overflow-hidden bg-white">
                                <img
                                    src="{{ $boundary['image_url'] }}"
                                    alt="{{ $boundary['title'] }}"
                                    class="size-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                        @else
                            <div class="flex aspect-[4/3] w-full items-center justify-center bg-sage-50/70 px-6 text-center text-sm leading-6 text-ink-muted">
                                <span>Gambar belum tersedia untuk {{ $boundary['title'] }}.</span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-6 sm:p-8">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-base font-bold leading-6">{{ $boundary['number'] }}</p>
                                    <h3 class="mt-3 text-xl font-bold leading-8">{{ $boundary['title'] }}</h3>
                                </div>
                                <dl class="min-w-0 rounded-xl border border-pine-900/20 px-4 py-3 sm:w-44 sm:shrink-0 lg:w-40 xl:w-44">
                                    <dt class="text-sm font-medium">Estimasi jejak karbon</dt>
                                    <dd class="mt-1 wrap-anywhere text-xl font-bold leading-snug tabular-nums">
                                        {{ \App\Support\Number::emissionId($boundary['emission'] ?? 0, 10) }} <span class="whitespace-nowrap text-sm font-semibold">kg CO₂e</span>
                                    </dd>
                                    @if (! ($boundary['has_emission_data'] ?? false))
                                        <dd class="mt-1 text-sm">Data belum tersedia</dd>
                                    @endif
                                </dl>
                            </div>
                            @if ($boundary['summary'])
                                <p class="mt-5 text-lg leading-[30px]">{{ $boundary['summary'] }}</p>
                            @endif
                            @if ($boundary['activities'] !== [])
                                <h4 class="mt-5 text-base font-bold leading-6">Kegiatan yang Disertakan</h4>
                                <ul class="mt-3 list-disc space-y-2 pl-6 text-base leading-[30px]">
                                    @foreach ($boundary['activities'] as $activity)
                                        <li>{{ $activity }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="mt-auto border-t border-pine-900/10 pt-5">
                                @if (! empty($boundary['report']))
                                    <a
                                        href="{{ $boundary['report']['pdf_url'] }}"
                                        x-on:click.prevent="openReport({{ $boundary['id'] }})"
                                        aria-haspopup="dialog"
                                        class="group inline-flex items-center gap-1.5 rounded text-base font-semibold leading-6 text-pine-900 underline-offset-4 transition-colors hover:text-sage-600 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-pine-900"
                                    >
                                        Lihat laporan
                                        <x-lucide-arrow-right class="size-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transform-none motion-reduce:transition-none" aria-hidden="true" />
                                    </a>
                                @else
                                    <p class="text-sm leading-6 text-ink-muted">Laporan belum tersedia.</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div
            x-show="openId !== null"
            x-cloak
            x-on:keydown.escape.window="closeReport()"
            x-on:click.self="closeReport()"
            x-transition:enter="transition ease-out-quiet duration-200 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in-quiet duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end justify-center bg-pine-900/40 backdrop-blur-[2px] sm:items-center sm:p-4"
            role="presentation"
        >
            <div
                x-ref="dialog"
                x-show="openId !== null"
                x-on:keydown.tab="trapFocus($event)"
                role="dialog"
                aria-modal="true"
                aria-labelledby="about-report-title"
                x-transition:enter="transition ease-out-quiet duration-200 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 translate-y-3 scale-[0.98] motion-reduce:transform-none"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in-quiet duration-150 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-[0.99] motion-reduce:transform-none"
                class="flex max-h-[92dvh] w-full max-w-[640px] flex-col overflow-hidden rounded-t-[24px] border border-line bg-white shadow-dialog sm:max-h-[90dvh] sm:rounded-[24px]"
            >
                <header class="relative shrink-0 bg-pine-900 px-5 py-4 text-white sm:px-6">
                    <p class="pr-12 text-[11px] font-medium tracking-[0.06em] text-sage-pale">
                        <span x-text="activeReport.number"></span>
                    </p>
                    <h2 id="about-report-title" class="mt-1.5 pr-10 text-lg font-semibold leading-snug sm:text-xl" x-text="activeReport.title"></h2>
                    <div class="mt-2 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                        <p class="text-xs leading-5 text-sage-pale/85" x-text="activeReport.scheme"></p>
                        <p class="flex items-baseline gap-1.5">
                            <span class="text-xl font-bold tabular-nums sm:text-2xl" x-text="activeReport.total_display"></span>
                            <span class="text-[11px] font-medium text-sage-pale">kg CO₂e</span>
                        </p>
                    </div>

                    <button
                        type="button"
                        x-ref="closeButton"
                        x-on:click="closeReport()"
                        class="absolute right-2 top-2 flex size-10 items-center justify-center rounded-full text-white/70 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        aria-label="Tutup laporan"
                    >
                        <x-lucide-x class="size-4" aria-hidden="true" />
                    </button>
                </header>

                <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-5 py-5 sm:px-6">
                    <section x-show="activeReport.stages.length > 0" aria-labelledby="about-report-stages">
                        <h3 id="about-report-stages" class="text-sm font-bold tracking-tight text-pine-900">Rincian per tahap</h3>
                        <p class="mt-0.5 text-[13px] leading-5 text-ink-muted">Kontribusi emisi tiap proses pada ruang lingkup ini.</p>
                        <div class="mt-3 overflow-x-auto">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Tahap</th>
                                        <th scope="col" class="text-right">Item</th>
                                        <th scope="col" class="text-right">Emisi (kg CO₂e)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(stage, index) in activeReport.stages" :key="index">
                                        <tr>
                                            <td class="font-medium text-pine-900" x-text="stage.name"></td>
                                            <td class="cell-num font-normal text-ink-muted" x-text="stage.count"></td>
                                            <td class="cell-num" x-text="stage.total_display"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="mt-5" aria-labelledby="about-report-items">
                        <h3 id="about-report-items" class="text-sm font-bold tracking-tight text-pine-900">Rincian aktivitas</h3>
                        <p class="mt-0.5 text-[13px] leading-5 text-ink-muted"><span x-text="activeReport.count"></span> baris perhitungan.</p>
                        <div class="mt-3 overflow-x-auto">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Aktivitas</th>
                                        <th scope="col">Kuantitas</th>
                                        <th scope="col">Faktor</th>
                                        <th scope="col" class="text-right">Emisi (kg CO₂e)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, index) in activeReport.items" :key="index">
                                        <tr>
                                            <td>
                                                <p class="text-[13.5px] font-medium text-pine-900" x-text="row.activity"></p>
                                                <template x-if="row.process">
                                                    <p class="mt-0.5 text-xs leading-4 text-ink-muted" x-text="row.process"></p>
                                                </template>
                                                <template x-if="row.option">
                                                    <p class="mt-0.5 text-xs leading-4 text-ink-muted" x-text="'Opsi: ' + row.option"></p>
                                                </template>
                                                <template x-if="!row.option && row.is_heritage">
                                                    <p class="mt-0.5 text-xs leading-4 text-ink-muted">Tahap manual tanpa emisi</p>
                                                </template>
                                            </td>
                                            <td class="whitespace-nowrap text-[13px] tabular-nums text-ink-soft" x-text="row.quantity_display"></td>
                                            <td class="whitespace-nowrap text-[13px] tabular-nums text-ink-muted">
                                                <span x-text="row.factor_display"></span>
                                                <template x-if="row.source">
                                                    <span class="block max-w-40 truncate text-xs" x-text="row.source"></span>
                                                </template>
                                            </td>
                                            <td class="cell-num" x-text="row.emission_display"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section x-show="activeReport.sources.length > 0" class="mt-5" aria-labelledby="about-report-sources">
                        <details class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-[13.5px] font-medium text-pine-900 [&::-webkit-details-marker]:hidden">
                                <span id="about-report-sources"><span x-text="activeReport.sources.length"></span> sumber faktor emisi</span>
                                <x-lucide-chevron-down class="size-4 shrink-0 text-ink-muted transition-transform group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <ul class="mt-2 divide-y divide-line border-t border-line">
                                <template x-for="(source, index) in activeReport.sources" :key="index">
                                    <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                        <span class="text-[13.5px] text-ink-soft" x-text="source.title"></span>
                                        <template x-if="source.link">
                                            <a x-bind:href="source.link" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[13px] font-semibold text-pine-900 hover:underline">
                                                Referensi
                                                <x-lucide-external-link class="size-3.5" aria-hidden="true" />
                                            </a>
                                        </template>
                                    </li>
                                </template>
                            </ul>
                        </details>
                    </section>
                </div>

                <footer class="flex shrink-0 flex-col gap-2 border-t border-line bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <button
                        type="button"
                        x-on:click="closeReport()"
                        class="btn btn-secondary h-11 sm:h-9"
                    >
                        Tutup
                    </button>
                    <a x-bind:href="activeReport.pdf_url" class="btn btn-primary h-11 sm:h-9">
                        Unduh PDF
                    </a>
                </footer>
            </div>
        </div>
    </section>

</x-landing.layouts.app>

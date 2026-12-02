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
                <p class="text-lg leading-[30px] lg:text-justify">Laporan Jejak Karbon Produk (Product Carbon Footprint/PCF Report) menyajikan estimasi total emisi gas rumah kaca (GRK) yang terkait dengan suatu produk tekstil berdasarkan batas sistem dan metode perhitungan yang telah ditetapkan.</p>
                <p class="text-lg leading-[30px] lg:text-justify">Hasil perhitungan dinyatakan dalam satuan ekuivalen karbon dioksida (CO₂e). Laporan ini membantu pengguna memahami besarnya jejak karbon produk, mengenali sumber emisi utama, serta mengevaluasi peluang pengurangan emisi dalam proses produksi.</p>
            </div>
            <div>
                <h3 class="text-2xl font-bold leading-8">Cakupan Laporan</h3>
                <ul class="mt-6 space-y-4 text-lg leading-[30px]">
                    <li class="flex gap-[14px]"><span aria-hidden="true">1.</span><span>Deskripsi produk dan jumlah produk yang dinilai.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">2.</span><span>Batas sistem dan tahapan produksi yang diperhitungkan.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">3.</span><span>Data aktivitas dan faktor emisi yang digunakan.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">4.</span><span>Total estimasi emisi GRK dan rincian kontribusi setiap aktivitas.</span></li>
                    <li class="flex gap-[14px]"><span aria-hidden="true">5.</span><span>Sumber data, asumsi, dan keterbatasan perhitungan.</span></li>
                </ul>
                <p class="mt-6 text-base italic leading-6">Emisi per unit produk ditampilkan apabila jumlah produk dan satuan yang digunakan telah ditetapkan dengan jelas.</p>
            </div>
        </div>
    </section>

    <section class="bg-white pb-20 pt-8 text-pine-900" aria-labelledby="boundaries-heading">
        <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-0">
            <h2 id="boundaries-heading" class="text-3xl font-bold leading-tight tracking-[-0.02em] sm:text-[40px] sm:leading-[48px]">{{ count($boundaries) === 4 ? 'Empat Ruang Lingkup Produksi' : 'Ruang Lingkup Produksi' }}</h2>
            <p class="mt-5 text-lg leading-[30px]">Ruang lingkup produksi menentukan kegiatan mana yang disertakan dalam perhitungan jejak karbon serta di mana penilaian dimulai dan berakhir. Setiap ruang lingkup memiliki rangkaian kegiatannya sendiri.</p>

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
                                    <h3 class="mt-3 text-2xl font-bold leading-8">{{ $boundary['title'] }}</h3>
                                    @if ($boundary['scope'])
                                        <p class="mt-2 text-base leading-6">{{ $boundary['scope'] }}</p>
                                    @endif
                                </div>
                                <dl class="min-w-0 rounded-xl border border-pine-900/20 px-4 py-3 sm:w-44 sm:shrink-0 lg:w-40 xl:w-44">
                                    <dt class="text-sm font-medium">Estimasi jejak karbon</dt>
                                    @if (isset($boundary['emission']))
                                        @php($amount = \App\Support\Number::emissionId($boundary['emission'], 10))
                                        <dd class="mt-1 wrap-anywhere text-xl font-bold leading-snug tabular-nums">
                                            {{ $amount }} <span class="whitespace-nowrap text-sm font-semibold">kg CO₂e</span>
                                        </dd>
                                        <dd class="mt-1 wrap-anywhere text-sm">Untuk {{ $boundary['basis'] }}</dd>
                                    @else
                                        <dd class="mt-1 text-sm font-semibold">Data belum tersedia</dd>
                                    @endif
                                </dl>
                            </div>
                            @if ($boundary['summary'])
                                <p class="mt-5 text-lg leading-[30px]">{{ $boundary['summary'] }}</p>
                            @endif
                            @if ($boundary['activities'] !== [])
                                <h4 class="mt-5 text-base font-bold leading-6">Kegiatan yang Disertakan</h4>
                                <ul class="mt-3 list-disc space-y-2 pl-6 text-lg leading-[30px]">
                                    @foreach ($boundary['activities'] as $activity)
                                        <li>{{ $activity }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

</x-landing.layouts.app>

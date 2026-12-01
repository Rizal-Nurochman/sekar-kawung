<x-landing.layouts.app>
    <x-slot:hero>
        <section class="mx-auto grid w-full max-w-[1152px] items-center gap-8 px-4 pb-20 pt-10 sm:px-6 lg:min-h-[734px] lg:grid-cols-[253px_minmax(0,1fr)] lg:items-start lg:gap-[32px] lg:pb-0 lg:pt-[150px] xl:grid-cols-[253px_867px] xl:px-0">
            <img
                src="{{ asset('images/landing/hero-mark.png') }}"
                alt="Motif Sekar Kawung"
                width="640"
                height="836"
                class="mx-auto h-auto w-44 object-contain sm:w-52 lg:mx-0 lg:h-[278px] lg:w-[253px]"
                fetchpriority="high"
            >
            <div class="min-w-0 lg:pt-[3px]">
                <img
                    src="{{ asset('images/landing/hero-wordmark.png') }}"
                    alt="Sekar Kawung"
                    width="1024"
                    height="177"
                    class="h-auto w-72 object-contain object-left sm:w-[450px] lg:-translate-y-[14px]"
                    fetchpriority="high"
                >
                <h1 class="-mt-2 font-serif text-3xl font-normal leading-tight text-black sm:text-4xl lg:-mt-[17px] lg:text-[36px] lg:leading-[64px] xl:w-max xl:origin-left xl:scale-x-[1.22] xl:text-[42px] xl:whitespace-nowrap">
                    Kalkulator Jejak Karbon Produk Tekstil
                </h1>

                <p class="mt-4 max-w-[60ch] text-pretty text-[18px] font-normal leading-7 tracking-normal text-ink-soft sm:max-w-[64ch] sm:text-[18px] sm:leading-8 lg:max-w-[65ch]">
                    Menghitung emisi gas rumah kaca dan jejak karbon produk tekstil tradisional Indonesia untuk mendukung produksi yang lebih berkelanjutan.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('calculator') }}"
                        class="inline-flex h-12 items-center justify-center rounded-full bg-pine-900 px-7 text-[15px] font-semibold leading-none tracking-normal text-white transition-colors hover:bg-pine-950"
                    >
                        Mulai Kalkulator Karbon
                    </a>
                    <a
                        href="{{ route('methodology') }}"
                        class="inline-flex h-12 items-center justify-center rounded-full border border-line-strong bg-white px-7 text-[15px] font-semibold leading-none tracking-normal text-pine-900 transition-colors hover:border-pine-900/20 hover:bg-mist-100"
                    >
                        Lihat Metodologi
                    </a>
                </div>
            </div>

            <div class="relative order-1 flex w-full flex-col items-center justify-center gap-5 lg:order-1">
                <img
                    src="{{ asset('images/landing/hero-mark-tight.webp') }}"
                    alt=""
                    aria-hidden="true"
                    width="640"
                    height="671"
                    class="h-auto w-52 object-contain object-center sm:w-64 lg:w-[280px] xl:w-[320px]"
                    fetchpriority="high"
                >
                <picture class="flex w-full justify-center">
                    <source srcset="{{ asset('images/landing/hero-wordmark-tight.webp') }}" type="image/webp">
                    <img
                        src="{{ asset('images/landing/hero-wordmark-tight.png') }}"
                        alt="Sekar Kawung"
                        width="1020"
                        height="148"
                        class="mx-auto h-auto w-[260px] object-contain object-center sm:w-[300px] lg:w-[280px] xl:w-[320px]"
                        fetchpriority="high"
                    >
                </picture>
            </div>
        </section>
    </div>

    {{-- About / Emissions --}}
    <section class="bg-pine-900 py-16 sm:py-24" aria-labelledby="emissions-heading">
        <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-0">
            <div class="grid items-center gap-10 lg:grid-cols-[536px_1fr] lg:gap-16">
                <div class="text-justify">
                    <h2 id="emissions-heading" class="text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl sm:leading-[1.15]">
                        Memahami Emisi Gas Rumah Kaca dan Jejak Karbon Produk Tekstil
                    </h2>
                    <p class="mt-6 max-w-[65ch] text-lg leading-8 text-sage-muted">
                        Emisi gas rumah kaca (GRK), seperti karbon dioksida (CO₂), metana (CH₄), dan dinitrogen oksida (N₂O), dilepaskan melalui berbagai aktivitas manusia, termasuk kegiatan produksi.
                    </p>
                    <p class="mt-4 max-w-[65ch] text-lg leading-8 text-sage-muted">
                        Jejak karbon produk (Product Carbon Footprint/PCF) mengukur total emisi GRK yang terkait dengan suatu produk sepanjang tahapan siklus hidup yang ditetapkan. Pada produk tekstil, emisi dapat berasal dari penyediaan bahan baku, pengolahan, pewarnaan, penggunaan energi, dan transportasi.
                    </p>
                    <p class="mt-4 max-w-[65ch] text-lg leading-8 text-sage-muted">
                        <strong>Kalkulator Sekar Kawung</strong> membantu menghitung emisi tersebut berdasarkan data aktivitas dan faktor emisi, dengan hasil dalam satuan <strong>kg CO₂e per unit produk.</strong> Hasilnya dapat digunakan untuk mengenali sumber emisi utama dan mengevaluasi peluang pengurangannya.
                    </p>
                </div>
                <img
                    src="https://res.cloudinary.com/ym6a6a9q/image/upload/c_limit,w_1200/f_auto/q_auto/v1796038272/156a7437-cdae-4be7-a764-f1371fa26f78.png"
                    srcset="
                        https://res.cloudinary.com/ym6a6a9q/image/upload/c_limit,w_480/f_auto/q_auto/v1796038272/156a7437-cdae-4be7-a764-f1371fa26f78.png 480w,
                        https://res.cloudinary.com/ym6a6a9q/image/upload/c_limit,w_768/f_auto/q_auto/v1796038272/156a7437-cdae-4be7-a764-f1371fa26f78.png 768w,
                        https://res.cloudinary.com/ym6a6a9q/image/upload/c_limit,w_1200/f_auto/q_auto/v1796038272/156a7437-cdae-4be7-a764-f1371fa26f78.png 1200w
                    "
                    sizes="(max-width: 768px) 100vw, 600px"
                    alt="Infografis tahapan produksi tekstil dari kapas hingga kain"
                    width="1200"
                    height="1200"
                    loading="lazy"
                    decoding="async"
                    class="h-auto w-full rounded-2xl object-contain"
                />
            </div>

            <div class="pt-16 sm:pt-24 text-center">
                <h3 class="text-2xl font-bold leading-8 tracking-tight text-white">Ruang Lingkup Produksi</h3>
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($boundaryCards as $card)
                        <x-landing.boundary-card :title="$card['title']" :body="$card['body']" />
                    @endforeach
                </div>
                <p class="mt-6 text-right">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-1 text-[15px] font-semibold leading-5 text-sage-pale transition-colors hover:text-white">Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 translate-y-px" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3" /></svg></a>
                </p>
            </div>
        </div>
    </section>

    {{-- Methodology --}}
    <section class="bg-white py-16 sm:py-24" aria-labelledby="methodology-heading">
        <div class="mx-auto grid w-full max-w-[1200px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[600px_1fr] lg:gap-16 lg:px-0">
            <img
                src="https://res.cloudinary.com/ym6a6a9q/image/upload/f_auto/q_auto/v1796094948/b7b28198-7223-455f-a2ef-b3e962685123.png"
                alt="Infografik ruang lingkup jejak karbon kain tenun Gedog Tuban"
                width="1200"
                height="660"
                loading="lazy"
                decoding="async"
                class="h-auto w-full rounded-2xl object-contain"
            />
            <div>
                <h2 id="methodology-heading" class="text-3xl font-bold leading-tight tracking-tight text-pine-900 sm:text-4xl sm:leading-[1.15]">Metodologi</h2>
                <p class="mt-6 max-w-[65ch] text-lg leading-8 text-ink-soft text-justify">
                    Ruang lingkup kajian ditentukan berdasarkan alur produksi tekstil, mulai dari pengolahan bahan baku hingga menjadi produk akhir, dan dapat disesuaikan dengan tahapan produksi yang dipilih pengguna. Batas sistem ditetapkan sesuai karakteristik dan proses aktual produk. Perhitungan emisi dilakukan berdasarkan penggunaan bahan, peralatan, dan energi pada setiap tahapan produksi yang berpengaruh terhadap besarnya jejak karbon produk.
                </p>
                <div class="mt-4 rounded-xl border border-pine-900 bg-mist-100 px-4 py-4 text-pine-900">
                    <p class="text-center text-xl font-bold leading-8">PCF = Σ (ADᵢ × EFᵢ)</p>
                    <p class="mt-2 text-center text-base font-bold leading-7">Jejak Karbon Produk = Data Aktivitas × Faktor Emisi</p>
                    <p class="mt-3 text-sm leading-6 text-justify">Satuan aktivitas harus sama dengan satuan yang dipakai faktor emisi. Total emisi dihitung dengan menjumlahkan kontribusi yang disertakan tanpa penghitungan ganda.</p>
                </div>
                <p class="mt-6 text-right">
                    <a href="{{ route('methodology') }}" class="inline-flex items-center gap-1 text-[15px] font-semibold leading-5 text-sage-600 transition-colors hover:text-pine-900">Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 translate-y-px" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3" /></svg></a>
                </p>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-white pb-16 sm:pb-24" aria-labelledby="cta-heading">
        <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-0">
            <div class="relative flex flex-col gap-6 overflow-clip rounded-3xl bg-pine-900 px-6 py-10 sm:px-12 lg:flex-row lg:items-center lg:justify-between">
                <img
                    src="{{ asset('images/landing/plant-silhouette.svg') }}"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute right-10 top-3 hidden w-56 opacity-90 lg:block"
                >
                <div class="relative">
                    <h2 id="cta-heading" class="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-[32px] sm:leading-10">Mulai Kenali Jejak Karbon Anda.</h2>
                    <p class="mt-3 max-w-[60ch] text-base leading-7 text-sage-muted">Siapkan data aktivitas Anda dan mulai perhitungan Emisi Jejak Karbon Anda!</p>
                </div>
                <a
                    href="{{ route('calculator') }}"
                    class="relative inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-foam-50 px-8 py-4 text-base font-semibold leading-6 text-pine-900 transition-colors hover:bg-white"
                >
                    Mulai Menghitung <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 translate-y-px" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
        </div>
    </section>
</x-landing.layouts.app>

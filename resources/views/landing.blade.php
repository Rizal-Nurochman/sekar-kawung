<x-landing.layouts.app>
    {{-- Hero Section --}}
    <section aria-labelledby="landing-hero-heading" class="relative isolate -mt-[58px] flex flex-col items-center justify-center overflow-hidden bg-mist-100 px-4 pb-14 pt-[58px] text-center sm:-mt-[66px] sm:px-6 sm:pb-20 sm:pt-[66px] lg:min-h-[800px] lg:pb-[66px]">
        <img
            src="{{ asset('images/landing/hero-background.png') }}"
            alt=""
            width="800"
            height="536"
            class="pointer-events-none absolute inset-0 -z-20 size-full object-cover object-top"
        >
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-mist-100/90"></div>

        <div class="mx-auto w-full max-w-[1059px] pt-10 sm:pt-16 lg:pt-0">
            <img
                src="{{ asset('images/landing/hero-gekiori-lockup.png') }}"
                alt="Gekiori oleh Sekar Kawung"
                width="1059"
                height="220"
                class="mx-auto block h-auto w-full"
                decoding="async"
                fetchpriority="high"
            >

            <div class="mx-auto mt-4 max-w-[867px] lg:mt-2">
                <h1 id="landing-hero-heading" class="text-balance text-2xl font-semibold leading-tight tracking-wide text-black sm:text-3xl lg:text-4xl lg:leading-[64px] lg:tracking-[0.1em]">
                    Kalkulator Jejak Karbon Produk Tekstil
                </h1>

                <p class="mt-2 text-pretty text-base leading-7 text-black sm:text-lg lg:text-xl lg:leading-8 lg:font-light lg:tracking-[0.1em]">
                    Menghitung emisi gas rumah kaca dan jejak karbon produk tekstil tradisional Indonesia untuk mendukung produksi yang lebih berkelanjutan.
                </p>

                <div class="mt-6 flex flex-wrap justify-center gap-3 sm:gap-6">
                    <a href="{{ route('calculator') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-pine-900 px-6 py-3 text-base font-semibold leading-none text-white transition-colors hover:bg-pine-950 lg:text-xl">Mulai Kalkulator</a>
                    <a href="{{ route('methodology') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-white px-6 py-3 text-base font-semibold leading-none text-pine-900 transition-colors hover:bg-mist-100 lg:text-xl">Lihat Metodologi</a>
                </div>
            </div>
        </div>
    </section>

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

    <section aria-labelledby="credits-title" class="bg-white px-4 py-12 text-center text-pine-900 sm:px-6 sm:py-16">
        <h2 id="credits-title" class="text-2xl font-bold sm:text-3xl">Credits:</h2>

        <ul class="mx-auto mt-4 flex max-w-3xl flex-wrap items-center justify-center gap-4 sm:gap-6">
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/bestari-saintek.png') }}" alt="Bestari Saintek" width="199" height="72" class="h-auto w-28 sm:w-36" decoding="async" loading="lazy">
            </li>
            <li class="relative aspect-[5/2] w-32 overflow-hidden bg-white sm:w-40">
                <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
                    <filter id="maranatha-logo-on-white" color-interpolation-filters="sRGB">
                        <feColorMatrix type="matrix" values="
                            0 0 0 0 0.02
                            0 0 0 0 0.38
                            0 0 0 0 0.61
                            0 0 2 0 -0.08" />
                    </filter>
                </svg>
                <img src="{{ asset('images/landing/credits/universitas-kristen-maranatha.jpg') }}" alt="Universitas Kristen Maranatha" width="1280" height="1280" class="absolute inset-x-0 top-1/2 h-auto w-full -translate-y-1/2" style="filter: url(#maranatha-logo-on-white)" decoding="async" loading="lazy">
            </li>
            <li class="flex items-center gap-3 sm:gap-4">
                <img src="{{ asset('images/landing/credits/sith-itb.jpg') }}" alt="SITH ITB" width="1280" height="596" class="h-auto w-24 sm:w-32" decoding="async" loading="lazy">
                <img src="{{ asset('images/landing/credits/institut-teknologi-bandung.jpg') }}" alt="Institut Teknologi Bandung" width="1280" height="1280" class="size-10 rounded-full sm:size-14" decoding="async" loading="lazy">
            </li>
            <li class="min-w-0">
                <img src="{{ asset('images/landing/credits/universitas-airlangga.webp') }}" alt="Universitas Airlangga" width="768" height="768" class="size-10 sm:size-14" decoding="async" loading="lazy">
            </li>
        </ul>

        <p class="mx-auto mt-4 max-w-[68ch] text-sm leading-6 text-ink-soft">
            Sistem perhitungan karbon ini dikembangkan melalui pendanaan Hibah Bestari Saintek – Kemendiktisaintek Tahun 2026, hasil kerja sama antara Universitas Kristen Maranatha, SITH ITB, dan Universitas Airlangga.
        </p>
    </section>
</x-landing.layouts.app>

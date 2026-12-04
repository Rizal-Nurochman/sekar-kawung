@php
    $items = $review['items'] ?? collect();
    $total = $review['total'] ?? 0.0;
    $sources = $review['sources'] ?? collect();
    $hotspot = $review['hotspot'] ?? null;
@endphp

<section class="mx-auto w-full max-w-[1200px] px-4 pb-20 sm:px-6 lg:px-0">
    <div class="mb-4">
        @include('landing.calculator._scheme-picker')
    </div>

    <h2 id="review-heading" class="mt-1 text-lg font-bold leading-7 tracking-tight text-pine-900">{{ $items->count() }} aktivitas</h2>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_17.5rem]">
        <div class="min-w-0 space-y-6">
            <div class="rounded-panel border border-line bg-white px-5 py-4">
                <p class="text-[13px] font-medium text-ink-muted">Total akhir</p>
                <p class="mt-1 flex flex-wrap items-baseline gap-x-2" aria-live="polite">
                    <span class="text-[32px] font-bold leading-10 tracking-tight tabular-nums text-pine-900">{{ \App\Support\Number::emissionId($total) }}</span>
                    <span class="text-[13px] font-medium text-ink-muted">kg CO2e</span>
                </p>
                @if ($hotspot)
                    <p class="mt-3 border-t border-line pt-3 text-[13px] leading-5 text-ink-soft">
                        Kontribusi terbesar: <span class="font-semibold text-pine-900">{{ $hotspot['activity'] }}</span>
                        ({{ \App\Support\Number::emissionId($hotspot['emission']) }} kg CO2e)
                    </p>
                @endif
            </div>

            <div class="rounded-panel border border-line bg-white px-5 py-4">
                <h3 class="text-sm font-semibold text-pine-900">Rincian aktivitas</h3>
                <p class="mt-0.5 text-[13px] leading-5 text-ink-muted">{{ $items->count() }} baris perhitungan.</p>

                @if ($items->isEmpty())
                    <p class="mt-3 text-[13px] text-ink-muted">Belum ada aktivitas yang diisi.</p>
                @else
                    <div class="mt-3 overflow-x-auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Aktivitas</th>
                                    <th scope="col">Kuantitas</th>
                                    <th scope="col">Faktor</th>
                                    <th scope="col" class="text-right">Emisi (kg CO2e)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $row)
                                    <tr>
                                        <td>
                                            <p class="text-[13.5px] font-medium text-pine-900">{{ $row['activity'] }}</p>
                                            @if ($row['process'])
                                                <p class="mt-0.5 text-xs leading-4 text-ink-muted">{{ $row['process'] }}</p>
                                            @endif
                                            @if ($row['option'])
                                                <p class="mt-0.5 text-xs leading-4 text-ink-muted">Opsi: {{ $row['option'] }}</p>
                                            @elseif ($row['is_heritage'])
                                                <p class="mt-0.5 text-xs leading-4 text-ink-muted">Tahap manual tanpa emisi</p>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-[13px] tabular-nums text-ink-soft">
                                            @if(($row['is_boolean'] ?? false) || ($row['input_type'] ?? '') === 'boolean')
                                                {{ $row['quantity_display'] ?? ((float) $row['quantity'] > 0 ? 'Ya' : 'Tidak') }}
                                            @else
                                                {{ \App\Support\Number::quantity($row['quantity']) }}{{ $row['unit'] !== '' ? ' '.$row['unit'] : '' }}
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-[13px] tabular-nums text-ink-muted">
                                            {{ \App\Support\Number::emissionId($row['factor']) }}
                                            @if ($row['source'])
                                                <span class="block max-w-40 truncate text-xs">{{ $row['source'] }}</span>
                                            @endif
                                        </td>
                                        <td class="cell-num">{{ \App\Support\Number::emissionId($row['emission']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            @if ($sources->isNotEmpty())
                <div class="rounded-panel border border-line bg-white px-5 py-4">
                    <h3 class="text-sm font-semibold text-pine-900">Sumber faktor emisi</h3>
                    <p class="mt-0.5 text-[13px] leading-5 text-ink-muted">Referensi yang dipakai pada perhitungan ini.</p>
                    <details class="group mt-2">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-[13.5px] font-medium text-pine-900 [&::-webkit-details-marker]:hidden">
                            <span>{{ $sources->count() }} sumber</span>
                            <x-lucide-chevron-down class="size-4 shrink-0 text-ink-muted transition-transform group-open:rotate-180" />
                        </summary>
                        <ul class="mt-2 divide-y divide-line border-t border-line">
                            @foreach ($sources as $source)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                    <span class="text-[13.5px] text-ink-soft">{{ $source->title }}</span>
                                    @if ($source->link_reference)
                                        <a href="{{ $source->link_reference }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[13px] font-semibold text-pine-900 hover:underline">
                                            Referensi
                                            <x-lucide-external-link class="size-3.5" />
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </div>
            @endif

            <nav class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between sm:flex-wrap" aria-label="Tindakan ulasan custom">
                <form method="POST" action="{{ route('calculator.custom.backFromReview') }}" class="w-full sm:w-auto">
                    @csrf
                    <button id="wizard-back-custom-review" type="submit" class="btn btn-secondary w-full sm:w-auto">Kembali ke aktivitas</button>
                </form>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                    <form
                        x-data="{}"
                        method="POST"
                        action="{{ route('calculator.reset') }}"
                        x-on:submit.prevent="$store.confirm.submit($event, {
                            title: 'Ulangi dari awal?',
                            description: 'Semua isian custom yang tersimpan akan dihapus.',
                            confirmLabel: 'Ulangi',
                            icon: 'rotate',
                            tone: 'default',
                        })"
                        class="w-full sm:w-auto"
                    >
                        @csrf
                        <button id="wizard-reset-custom" type="submit" class="btn btn-secondary w-full sm:w-auto">Ulangi</button>
                    </form>
                    <a id="calculator-pdf" href="{{ route('calculator.pdf') }}" class="btn btn-primary w-full text-center sm:w-auto">Unduh PDF</a>
                </div>
            </nav>
        </div>

        <aside class="hidden lg:block" aria-label="Ringkasan akhir custom">
            <div class="sticky top-24 space-y-4">
                <div class="rounded-panel border border-line bg-white px-5 py-4">
                    <p class="text-[13px] font-medium text-ink-muted">Total akhir</p>
                    <p class="flex flex-wrap items-baseline gap-x-1.5">
                        <span class="text-xl font-bold tracking-tight tabular-nums text-pine-900">{{ \App\Support\Number::emissionId($total) }}</span>
                        <span class="text-[12px] font-medium text-ink-muted">kg CO2e</span>
                    </p>
                    <p class="mt-2 text-[12px] tabular-nums text-ink-muted">{{ $items->count() }} aktivitas · {{ $items->where(fn ($r) => (float) $r['quantity'] > 0)->count() }} terisi</p>
                </div>
            </div>
        </aside>
    </div>
</section>

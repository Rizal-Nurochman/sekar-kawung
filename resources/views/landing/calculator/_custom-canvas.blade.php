@php
    $customEntries = $customEntries ?? [];
    $activityLibrary = $activityLibrary ?? [];
@endphp

<section class="mx-auto w-full max-w-[1200px] px-4 pb-24 sm:px-6 lg:px-0"
    x-data="customSchemeBuilder({ library: @js($activityLibrary), entries: @js($customEntries) })"
>
    <div class="mb-4">
        @include('landing.calculator._scheme-picker')
    </div>

    <h2 class="text-lg font-bold leading-7 tracking-tight text-pine-900">
        Racik Aktivitas Sendiri
        <span class="ml-2 text-[13px] font-medium tabular-nums text-ink-muted" x-text="`${count} aktivitas`">{{ count($customEntries) }} aktivitas</span>
    </h2>
    <p class="mt-1 text-[13px] leading-5 text-ink-muted">Pilih aktivitas dari pustaka Sekar Kawung, atur kuantitas, dan susun urutan proses Anda.</p>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_17.5rem]">
        <div class="min-w-0">
            <x-admin.ui.errors />

            {{-- Empty state --}}
            <div x-show="rows.length === 0" x-cloak class="flex min-h-[28dvh] flex-col items-center justify-center rounded-2xl border border-dashed border-line bg-white px-6 py-12 text-center">
                <p class="text-[15px] font-semibold text-pine-900">Belum ada aktivitas</p>
                <p class="mt-1 max-w-sm text-[13px] leading-5 text-ink-muted">Tambah aktivitas pertama di bawah untuk mulai meracik skema Anda.</p>
                <button type="button" id="custom-add-first" class="btn btn-primary mt-4" x-on:click="addRow()">+ Tambah aktivitas</button>
            </div>

            {{-- Ledger --}}
            <div x-show="rows.length > 0" class="relative">
                <div class="absolute left-3 top-2 bottom-2 hidden w-0.5 bg-sage-200/70 lg:block" aria-hidden="true"></div>
                <div class="space-y-3">
                    <template x-for="(row, idx) in rows" :key="row.uid">
                        <div data-custom-row class="group relative rounded-2xl border border-line bg-white p-4 pl-4 lg:pl-8">
                            <div class="absolute left-0 top-6 hidden h-2 w-2 -translate-x-[3px] rounded-full bg-sage-300 lg:block" aria-hidden="true"></div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold tracking-widest tabular-nums text-ink-muted" x-text="String(idx + 1).padStart(2, '0')">01</span>
                                <div class="flex items-center gap-1">
                                    <button type="button" class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-transparent text-ink-muted hover:border-line hover:bg-sage-50 hover:text-pine-900 disabled:opacity-40"
                                        x-bind:disabled="idx === 0"
                                        x-on:click="moveUp(row.uid)"
                                        aria-label="Pindah ke atas"
                                        title="Pindah ke atas"
                                    >↑</button>
                                    <button type="button" class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-transparent text-ink-muted hover:border-line hover:bg-sage-50 hover:text-pine-900 disabled:opacity-40"
                                        x-bind:disabled="idx === rows.length - 1"
                                        x-on:click="moveDown(row.uid)"
                                        aria-label="Pindah ke bawah"
                                        title="Pindah ke bawah"
                                    >↓</button>
                                    <button type="button" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted hover:bg-red-50 hover:text-red-700"
                                        x-on:click="removeRow(row.uid)"
                                        aria-label="Hapus aktivitas"
                                        title="Hapus"
                                    >✕</button>
                                </div>
                            </div>

                            {{-- Searchable combobox --}}
                            <div class="relative mt-2">
                                <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-ink-muted">Aktivitas</label>
                                <input
                                    type="text"
                                    x-model="searchStates[row.uid].query"
                                    x-on:input="onSearchInput(row.uid)"
                                    x-on:focus="searchStates[row.uid].open = true"
                                    x-on:keydown="comboboxKeydown($event, row.uid)"
                                    placeholder="Ketik untuk mencari aktivitas..."
                                    autocomplete="off"
                                    class="control h-11 w-full pr-10"
                                    x-bind:id="'custom-search-' + row.uid"
                                    role="combobox"
                                    aria-autocomplete="list"
                                    x-bind:aria-expanded="searchStates[row.uid]?.open ? 'true' : 'false'"
                                >
                                <span class="pointer-events-none absolute right-3 top-1/2 mt-2 -translate-y-1/2 text-ink-muted">⌕</span>

                                <div x-show="searchStates[row.uid]?.open" x-cloak
                                    x-transition
                                    class="absolute left-0 top-full z-20 mt-1 max-h-72 w-full overflow-auto rounded-xl border border-line bg-white p-1.5 shadow-[0_20px_44px_-16px_rgba(0,53,36,0.28)]"
                                >
                                    <template x-if="filteredFor(row.uid).length === 0">
                                        <p class="px-3 py-2 text-[13px] text-ink-muted">Tidak ada aktivitas yang cocok.</p>
                                    </template>
                                    <template x-for="(item, cIdx) in filteredFor(row.uid)" :key="item.id">
                                        <button type="button"
                                            x-on:click="selectActivity(row.uid, item)"
                                            x-bind:class="{
                                                'bg-sage-50/70 ring-1 ring-sage-200': cIdx === searchStates[row.uid]?.activeIndex,
                                                'bg-sage-50 font-semibold': row.activity_id === item.id
                                            }"
                                            class="flex w-full items-start gap-2 rounded-lg px-3 py-2.5 text-left transition-colors hover:bg-sage-50"
                                        >
                                            <span class="mt-0.5 inline-block h-1.5 w-1.5 shrink-0 rounded-full"
                                                x-bind:class="item.isHeritage ? 'bg-zinc-300' : 'bg-emerald-500'"
                                            ></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block text-[13.5px] font-medium leading-5 text-pine-900" x-text="item.description"></span>
                                                <span class="mt-0.5 block text-[11.5px] leading-4 text-ink-muted">
                                                    <span x-text="item.process ?? ''"></span>
                                                    <span x-show="item.process"> · </span>
                                                    <span x-text="(item.unit || 'tanpa satuan')"></span>
                                                </span>
                                            </span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- Option dropdown --}}
                            <div x-show="row.hasOptions" x-cloak class="mt-3">
                                <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-ink-muted">Opsi</label>
                                <select class="control h-11 w-full"
                                    x-model.number="row.option_id"
                                    x-on:change="onOptionChange(row)"
                                    x-bind:id="'custom-option-' + row.uid"
                                >
                                    <option :value="null">Pilih opsi</option>
                                    <template x-for="opt in row.optionsList" :key="opt.id">
                                        <option :value="opt.id" x-text="opt.description"></option>
                                    </template>
                                </select>
                            </div>

                            {{-- Quantity + unit --}}
                            <div class="mt-3">
                                <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-ink-muted">Kuantitas</label>
                                <div class="flex h-11 items-stretch overflow-hidden rounded-xl border border-mist-100 bg-white focus-within:border-sage-600 focus-within:ring-2 focus-within:ring-sage-600/15">
                                    <input type="number" inputmode="decimal" min="0" step="any"
                                        x-model.number="row.quantity"
                                        x-on:input="syncHidden()"
                                        x-on:focus="selectOnFocus($event)"
                                        placeholder="0"
                                        class="min-w-0 flex-1 bg-transparent px-3.5 text-[15px] tabular-nums text-ink-soft outline-none placeholder:text-slate-300"
                                        data-quantity-input
                                        x-bind:id="'custom-qty-' + row.uid"
                                    >
                                    <span class="flex w-28 shrink-0 items-center justify-center truncate bg-mist-100 px-3 text-center text-[13px] font-medium leading-5 text-pine-900"
                                        x-text="row.unit || '-'"
                                        data-unit-pill
                                    >-</span>
                                </div>
                            </div>

                            {{-- Hidden fields for form submit (recreated via rows) --}}
                            <input type="hidden" x-bind:name="`items[${idx}][activity_id]`" x-bind:value="row.activity_id ?? ''">
                            <input type="hidden" x-bind:name="`items[${idx}][option_id]`" x-bind:value="row.option_id ?? ''">
                            <input type="hidden" x-bind:name="`items[${idx}][quantity]`" x-bind:value="row.quantity">
                            <input type="hidden" x-bind:name="`items[${idx}][sort]`" x-bind:value="row.sort">
                            <input type="hidden" x-bind:name="`items[${idx}][uid]`" x-bind:value="row.uid">
                        </div>
                    </template>
                </div>

                <button type="button" id="custom-add" class="btn btn-secondary mt-4" x-on:click="addRow()">+ Tambah aktivitas</button>
            </div>

            {{-- Save + review actions --}}
            <form id="custom-form" method="POST" action="{{ route('calculator.custom.review') }}" class="mt-6 flex flex-wrap items-center justify-between gap-3">
                @csrf
                <template x-for="(row, idx) in rows" :key="'f-' + row.uid">
                    <div class="hidden">
                        <input type="hidden" x-bind:name="`items[${idx}][activity_id]`" x-bind:value="row.activity_id ?? ''">
                        <input type="hidden" x-bind:name="`items[${idx}][option_id]`" x-bind:value="row.option_id ?? ''">
                        <input type="hidden" x-bind:name="`items[${idx}][quantity]`" x-bind:value="row.quantity">
                        <input type="hidden" x-bind:name="`items[${idx}][sort]`" x-bind:value="row.sort">
                        <input type="hidden" x-bind:name="`items[${idx}][uid]`" x-bind:value="row.uid">
                    </div>
                </template>

                <div class="flex items-center gap-2">
                    <button type="submit" form="custom-form-save" id="custom-save" class="btn btn-secondary">Simpan</button>
                    <button type="submit" id="custom-review-btn" class="btn btn-primary" x-bind:disabled="rows.length === 0" x-bind:class="{ 'opacity-50 pointer-events-none': rows.length === 0 }">Lihat ulasan</button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" form="custom-reset-form" id="custom-reset" class="btn btn-secondary">Ulangi</button>
                </div>
            </form>

            <form id="custom-form-save" method="POST" action="{{ route('calculator.custom.save') }}" class="hidden">
                @csrf
                <template x-for="(row, idx) in rows" :key="'s-' + row.uid">
                    <div>
                        <input type="hidden" x-bind:name="`items[${idx}][activity_id]`" x-bind:value="row.activity_id ?? ''">
                        <input type="hidden" x-bind:name="`items[${idx}][option_id]`" x-bind:value="row.option_id ?? ''">
                        <input type="hidden" x-bind:name="`items[${idx}][quantity]`" x-bind:value="row.quantity">
                        <input type="hidden" x-bind:name="`items[${idx}][sort]`" x-bind:value="row.sort">
                        <input type="hidden" x-bind:name="`items[${idx}][uid]`" x-bind:value="row.uid">
                    </div>
                </template>
            </form>

            <form id="custom-reset-form" method="POST" action="{{ route('calculator.reset') }}" class="hidden">
                @csrf
            </form>
        </div>

        <aside class="hidden lg:block" aria-label="Ringkasan kustom">
            <div class="sticky top-24 space-y-4" data-custom-total-rail>
                <div class="rounded-panel border border-line bg-white px-5 py-4">
                    <p class="text-[13px] font-medium text-ink-muted">Total sementara</p>
                    <p class="flex flex-wrap items-baseline gap-x-1.5">
                        <span id="total-sementara-custom" class="text-2xl font-bold leading-9 tracking-tight tabular-nums text-pine-900" x-text="formattedTotal">0</span>
                        <span class="text-[13px] font-medium text-ink-muted">kg CO2e</span>
                    </p>
                    <p class="mt-2 text-[12px] tabular-nums text-ink-muted"><span x-text="count">0</span> aktivitas</p>
                </div>
            </div>
        </aside>
    </div>

    <div class="fixed inset-x-0 bottom-0 z-20 border-t border-line bg-white/95 px-4 py-3 backdrop-blur lg:hidden">
        <p class="flex flex-wrap items-baseline gap-x-1.5" aria-live="polite">
            <span id="total-sementara-custom-mobile" class="text-lg font-bold tabular-nums text-pine-900" x-text="formattedTotal">0</span>
            <span class="text-xs font-medium text-ink-muted">kg CO2e</span>
        </p>
    </div>
</section>

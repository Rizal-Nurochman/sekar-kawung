@props([
    'id',
    'schemes',
    'selected' => null,
    'variant' => 'hero',
    'submitOnChange' => false,
    'confirmTitle' => 'Ganti skema?',
    'confirmMessage' => null,
    'showCustom' => true,
])

@php
    use App\Actions\Public\CalculatorWizard;

    $schemes = collect($schemes);
    $isCompact = $variant === 'compact';
    $label = $isCompact ? 'Skema' : 'Skema perhitungan';
    $selectedValue = (string) ($selected ?? '');

    $isCustomSelected = $selectedValue === CalculatorWizard::CUSTOM_SENTINEL;

    $selectedScheme = $selectedValue === '' || $isCustomSelected
        ? null
        : $schemes->first(fn ($scheme) => (string) $scheme->getKey() === $selectedValue);

    if ($selectedValue !== '' && ! $isCustomSelected && $selectedScheme === null) {
        $selectedValue = '';
    }

    $selectedName = $isCustomSelected
        ? 'Racik Aktivitas Sendiri'
        : ($selectedScheme?->description ?? 'Semua skema');

    $sekarOptions = collect([['value' => '', 'name' => 'Semua skema', 'kind' => 'sekar', 'isDefault' => true]])
        ->concat($schemes->map(fn ($scheme) => [
            'value' => (string) $scheme->getKey(),
            'name' => (string) $scheme->description,
            'kind' => 'sekar',
            'isDefault' => false,
        ]))->values();

    $kustomOptions = collect();
    if ($showCustom) {
        $kustomOptions = $kustomOptions->push([
            'value' => CalculatorWizard::CUSTOM_SENTINEL,
            'name' => 'Racik Aktivitas Sendiri',
            'kind' => 'kustom',
            'isDefault' => false,
        ]);
    }

    $sections = collect([
        ['id' => 'sekar-kawung', 'label' => 'Sekar Kawung', 'options' => $sekarOptions],
        ['id' => 'kustom', 'label' => 'Kustom', 'options' => $kustomOptions],
    ])->filter(fn ($s) => $s['options']->isNotEmpty())->values();

    $flatOptions = $sections->flatMap(fn ($sec) => collect($sec['options'])->map(fn ($opt) => array_merge($opt, ['sectionId' => $sec['id'], 'sectionLabel' => $sec['label']])))->values();
    $options = $flatOptions->map(fn ($o) => ['value' => $o['value'], 'name' => $o['name'], 'kind' => $o['kind']])->values();
@endphp

<div
    x-data="schemeSelect({
        sections: @js($sections),
        flatOptions: @js($flatOptions),
        options: @js($options),
        selected: @js($selectedValue),
        submitOnChange: @js($submitOnChange),
        confirmTitle: @js($confirmTitle),
        confirmMessage: @js($confirmMessage),
    })"
    x-on:click.outside="close()"
    class="{{ $isCompact ? 'flex w-full items-center gap-2 sm:inline-flex sm:w-auto' : 'block' }}"
>
    <label
        id="{{ $id }}-label"
        for="{{ $id }}"
        x-on:click.prevent="$refs.trigger?.focus()"
        class="{{ $isCompact ? 'shrink-0 whitespace-nowrap text-[13px] font-medium text-ink-muted' : 'mb-2 block text-[13px] font-medium text-ink-muted' }}"
    >{{ $label }}</label>

    <div class="{{ $isCompact ? 'relative min-w-0 flex-1 sm:w-80 sm:flex-none' : 'relative' }}">
        <select
            id="{{ $id }}"
            name="scheme_id"
            x-model="value"
            x-bind:hidden="ready"
            class="control {{ $isCompact ? 'h-10 w-full sm:w-80' : 'h-12 w-full' }}"
        >
            <optgroup label="Sekar Kawung">
                <option value="" @selected($selectedValue === '')>Semua skema</option>
                @foreach ($schemes as $scheme)
                    <option value="{{ $scheme->id }}" @selected($selectedValue === (string) $scheme->id)>{{ $scheme->description }}</option>
                @endforeach
            </optgroup>
            @if ($showCustom)
                <optgroup label="Kustom">
                    <option value="{{ \App\Actions\Public\CalculatorWizard::CUSTOM_SENTINEL }}" @selected($isCustomSelected)>Racik Aktivitas Sendiri</option>
                </optgroup>
            @endif
        </select>

        <div x-show="ready" x-cloak>
            <button
                type="button"
                id="{{ $id }}-trigger"
                x-ref="trigger"
                role="combobox"
                aria-haspopup="listbox"
                aria-controls="{{ $id }}-listbox"
                aria-labelledby="{{ $id }}-label {{ $id }}-value"
                x-bind:aria-expanded="open"
                x-bind:aria-activedescendant="open ? flatOptions[active]?.value ? '{{ $id }}-option-' + active : null : null"
                x-bind:title="selectedName"
                x-on:click="toggle()"
                x-on:keydown="onKeydown($event)"
                class="flex w-full items-center border border-line-strong bg-white text-left transition-colors hover:border-sage-600/50 hover:bg-sage-50/40 {{ $isCompact ? 'h-10 gap-2 rounded-control py-1.5 pl-3 pr-2.5 sm:w-80' : 'h-12 gap-3 rounded-2xl px-4 shadow-[0_1px_2px_rgba(0,53,36,0.04)]' }}"
            >
                <span
                    id="{{ $id }}-value"
                    x-text="selectedName"
                    class="min-w-0 flex-1 truncate font-semibold leading-5 text-pine-900 {{ $isCompact ? 'text-[13.5px]' : 'text-[15px]' }}"
                >{{ $selectedName }}</span>

                <x-lucide-chevron-down
                    class="ml-1 size-4 shrink-0 text-ink-muted transition-transform duration-200 motion-reduce:transition-none"
                    x-bind:class="{ 'rotate-180': open }"
                    aria-hidden="true"
                />
            </button>

            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
                x-transition:enter-start="opacity-0 -translate-y-1 scale-[0.98] motion-reduce:transform-none"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100 motion-reduce:transform-none"
                x-transition:leave="transition ease-in duration-100 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100 motion-reduce:transform-none"
                x-transition:leave-end="opacity-0 -translate-y-1 scale-[0.98] motion-reduce:transform-none"
                class="absolute left-0 top-full z-30 mt-2 overflow-hidden rounded-panel border border-line bg-white shadow-[0_20px_44px_-16px_rgba(0,53,36,0.28)] {{ $isCompact ? 'w-full sm:w-80' : 'w-full' }}"
            >
<div
                x-ref="list" id="{{ $id }}-listbox" role="listbox" aria-labelledby="{{ $id }}-label" x-on:mouseleave="active = selectedIndex" class="max-h-80 overflow-y-auto overscroll-contain">
                    <template x-for="(section, sIdx) in sections" :key="section.id">
                        <div role="group" x-bind:aria-labelledby="'{{ $id }}-group-' + section.id" x-bind:class="sIdx > 0 ? 'border-t border-line bg-foam-50/50' : ''">
                            <p x-bind:id="'{{ $id }}-group-' + section.id" class="px-3.5 pt-2.5 pb-1 text-[11px] font-semibold tracking-wide text-ink-muted" x-text="section.label"></p>
                            <ul class="p-1.5 pt-0">
                                <template x-for="(opt, oIdx) in section.options" :key="section.id + '-' + opt.value">
                                    <li
                                        role="option"
                                        x-bind:id="'{{ $id }}-option-' + flatIndexFor(section.id, opt.value)"
                                        x-bind:aria-selected="opt.value === value"
                                        x-on:click="select(flatIndexFor(section.id, opt.value))"
                                        x-on:mousedown.prevent
                                        x-on:mouseenter="active = flatIndexFor(section.id, opt.value)"
                                        x-bind:class="{
                                            'bg-sage-50 font-semibold text-pine-900': opt.value === value,
                                            'font-medium text-ink-soft': opt.value !== value,
                                            'bg-sage-50/60': opt.value !== value && active === flatIndexFor(section.id, opt.value),
                                        }"
                                        class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2.5 text-[13.5px] leading-5 transition-colors"
                                    >
                                        <template x-if="opt.kind === 'sekar'">
                                            <img src="{{ asset('images/landing/hero-mark.png') }}" alt="" width="24" height="24" class="size-6 shrink-0 rounded object-contain" aria-hidden="true" loading="lazy" decoding="async">
                                        </template>
                                        <template x-if="opt.kind === 'kustom'">
                                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-foam-100 text-[13px] text-pine-900" aria-hidden="true">✎</span>
                                        </template>
                                        <span class="min-w-0 flex-1 truncate" x-text="opt.name"></span>
                                        <span x-show="opt.isDefault" class="shrink-0 rounded-full bg-sage-100 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-pine-900">Default</span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>
                </div>

            </div>
        </div>
    </div>
</div>

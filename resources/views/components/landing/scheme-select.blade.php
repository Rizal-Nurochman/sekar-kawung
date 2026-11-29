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
        ? 'Skema Kustom — racik aktivitas sendiri'
        : ($selectedScheme?->description ?? 'Semua skema');

    $options = collect([['value' => '', 'name' => 'Semua skema', 'kind' => 'all']])
        ->concat($schemes->map(fn ($scheme) => [
            'value' => (string) $scheme->getKey(),
            'name' => (string) $scheme->description,
            'kind' => 'scheme',
        ]));

    if ($showCustom) {
        $options = $options->push([
            'value' => CalculatorWizard::CUSTOM_SENTINEL,
            'name' => 'Skema Kustom — racik aktivitas sendiri',
            'kind' => 'custom',
        ]);
    }

    $options = $options->values();
@endphp

<div
    x-data="schemeSelect({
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
            <option value="" @selected($selectedValue === '')>Semua skema</option>
            @foreach ($schemes as $scheme)
                <option value="{{ $scheme->id }}" @selected($selectedValue === (string) $scheme->id)>{{ $scheme->description }}</option>
            @endforeach
            @if ($showCustom)
                <option value="{{ \App\Actions\Public\CalculatorWizard::CUSTOM_SENTINEL }}" @selected($isCustomSelected)>Skema Kustom — racik aktivitas sendiri</option>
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
                x-bind:aria-activedescendant="open ? '{{ $id }}-option-' + active : null"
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
                <ul
                    x-ref="list"
                    id="{{ $id }}-listbox"
                    role="listbox"
                    aria-labelledby="{{ $id }}-label"
                    x-on:mouseleave="active = selectedIndex"
                    class="max-h-80 overflow-y-auto overscroll-contain p-1.5"
                >
                    <template x-for="(option, index) in options" :key="option.value + '-' + index">
                        <li
                            role="option"
                            x-bind:id="'{{ $id }}-option-' + index"
                            x-bind:aria-selected="option.value === value"
                            x-on:click="select(index)"
                            x-on:mousedown.prevent
                            x-on:mouseenter="active = index"
                            x-bind:class="{
                                'bg-sage-50 font-semibold text-pine-900': option.value === value,
                                'font-medium text-ink-soft': option.value !== value,
                                'bg-sage-50/60': option.value !== value && active === index,
                                'border-t border-line mt-1 pt-1': option.kind === 'custom',
                            }"
                            class="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-3 text-[13.5px] leading-5 transition-colors"
                        >
                            <span x-show="option.kind === 'custom'" class="shrink-0 text-[13px]">✦</span>
                            <span class="min-w-0 flex-1 break-words" x-text="option.name"></span>
                        </li>
                    </template>
                </ul>

                @if ($confirmMessage)
                    <p class="border-t border-line bg-foam-50 px-3.5 py-2.5 text-xs leading-4 text-ink-muted">
                        {{ $confirmMessage }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

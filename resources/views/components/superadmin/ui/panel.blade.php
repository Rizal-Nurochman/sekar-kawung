@props(['bleed' => false])
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-panel border border-line bg-white']) }}>
    @isset($header)
        <div class="border-b border-line bg-white px-4 py-3 sm:px-5">{{ $header }}</div>
    @endisset
    <div @class(['px-4 py-4 sm:px-5' => !$bleed, 'p-0' => $bleed])>{{ $slot }}</div>
    @isset($footer)
        <div class="border-t border-line bg-sage-50/40 px-4 py-2.5 sm:px-5">{{ $footer }}</div>
    @endisset
</div>

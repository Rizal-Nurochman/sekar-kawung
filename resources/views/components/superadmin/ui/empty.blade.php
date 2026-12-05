@props(['title', 'description' => null])
<div {{ $attributes->merge(['class' => 'px-5 py-10']) }}>
    <div class="flex items-start gap-3">
        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-control border border-line bg-sage-50/60 text-ink-muted [&_svg]:size-4">
            @isset($icon) {{ $icon }} @else <x-lucide-inbox /> @endisset
        </span>
        <div class="min-w-0">
            <p class="text-[13.5px] font-semibold leading-6 text-pine-900">{{ $title }}</p>
            @if($description)<p class="mt-1 max-w-[52ch] text-[13px] leading-5 text-ink-muted">{{ $description }}</p>@endif
            @isset($action)<div class="mt-3">{{ $action }}</div>@endisset
        </div>
    </div>
</div>

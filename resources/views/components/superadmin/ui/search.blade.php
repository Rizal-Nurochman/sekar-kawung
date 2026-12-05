@props(['placeholder' => 'Cari…', 'value' => null, 'label' => 'Cari'])
@php $val = $value ?? request('q',''); @endphp
<div class="flex items-center gap-2">
<form method="GET" class="relative">
    <x-lucide-search class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-ink-muted/50" />
    <input name="q" value="{{ $val }}" placeholder="{{ $placeholder }}" aria-label="{{ $label }}"
           class="h-8 w-full max-w-52 rounded-control border border-line-strong bg-white pl-8 pr-3 text-[13px] placeholder:text-ink-muted/50 focus:border-pine-900/30 focus:outline-none focus:ring-2 focus:ring-pine-900/10 sm:w-52" />
    @foreach(request()->except('q','page') as $k=>$v)<input type="hidden" name="{{ $k }}" value="{{ $v }}" />@endforeach
</form>
@if($val!=='')<a href="{{ url()->current() }}" class="text-[11px] font-medium text-ink-muted hover:text-pine-900">Reset</a>@endif
</div>

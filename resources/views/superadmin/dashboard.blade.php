<x-superadmin.layouts.app title="Dashboard" heading="Dashboard">
    <x-slot:actions><x-admin.ui.button :href="route('superadmin.schemes.index')" size="sm"><x-lucide-layers class="size-3.5" /> Kelola skema</x-admin.ui.button></x-slot:actions>
    <div class="space-y-5">
        <p class="max-w-[60ch] text-[12.5px] leading-5 text-ink-muted">Data di sini langsung mempengaruhi kalkulator.</p>
        <div class="space-y-6">
            <section>
                <h2 class="text-[13px] font-semibold text-pine-900">Skema</h2>
                @if($schemes->isEmpty())<x-superadmin.ui.panel class="mt-2"><x-superadmin.ui.empty title="Belum ada skema"><x-slot:icon><x-lucide-layers /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.schemes.create')" variant="primary" size="sm">Tambah skema</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
                @else<div class="mt-2 overflow-hidden rounded-panel border border-line bg-white divide-y divide-line">@foreach($schemes as $item)<a href="{{ $item['route_param'] ? route($item['route'],$item['route_param']) : route($item['route']) }}" class="group flex items-center gap-3 px-4 py-3 hover:bg-sage-50/50"><span class="flex size-7 shrink-0 items-center justify-center rounded-control border border-line bg-sage-50/50 text-sage-600"><x-dynamic-component :component="'lucide-'.$item['icon']" class="size-3.5" /></span><div class="min-w-0 flex-1"><p class="text-[13px] font-medium text-pine-900">{{ $item['name'] }}</p><p class="mt-0.5 truncate text-[11.5px] text-ink-muted">{{ $item['description'] }}</p></div><span class="shrink-0 text-[11px] text-ink-muted">{{ $item['count'] }} {{ $item['unit'] }}</span><x-lucide-chevron-right class="size-3.5 shrink-0 text-ink-muted/30 group-hover:text-ink-muted" /></a>@endforeach</div>@endif
            </section>
            <section>
                <h2 class="text-[13px] font-semibold text-pine-900">Referensi</h2>
                <div class="mt-2 overflow-hidden rounded-panel border border-line bg-white divide-y divide-line">@foreach($reference as $item)<a href="{{ $item['route_param'] ? route($item['route'],$item['route_param']) : route($item['route']) }}" class="group flex items-center gap-3 px-4 py-3 hover:bg-sage-50/50"><span class="flex size-7 shrink-0 items-center justify-center rounded-control border border-line bg-sage-50/50 text-sage-600"><x-dynamic-component :component="'lucide-'.$item['icon']" class="size-3.5" /></span><div class="min-w-0 flex-1"><p class="text-[13px] font-medium text-pine-900">{{ $item['name'] }}</p><p class="mt-0.5 truncate text-[11.5px] text-ink-muted">{{ $item['description'] }}</p></div><span class="shrink-0 text-[11px] text-ink-muted">{{ $item['count'] }} {{ $item['unit'] }}</span><x-lucide-chevron-right class="size-3.5 shrink-0 text-ink-muted/30 group-hover:text-ink-muted" /></a>@endforeach</div>
            </section>
        </div>
    </div>
</x-superadmin.layouts.app>

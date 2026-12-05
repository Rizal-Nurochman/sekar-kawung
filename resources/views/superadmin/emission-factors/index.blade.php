<x-superadmin.layouts.app title="Faktor emisi" heading="Faktor emisi">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Faktor emisi']]" /></x-slot:breadcrumbs>
    <x-slot:actions><x-admin.ui.button :href="route('superadmin.emission-factors.create')" variant="primary" size="sm"><x-lucide-plus class="size-3.5" /> Tambah</x-admin.ui.button></x-slot:actions>
    <div class="space-y-3">
        <div class="flex items-center gap-2.5">
            <span class="text-[12px] text-ink-muted"><span class="font-semibold tabular-nums text-pine-900">{{ $factors->total() }}</span> faktor</span>
            <x-superadmin.ui.search placeholder="Cari satuan" />
        </div>
        @if($factors->isEmpty())
            <x-superadmin.ui.panel><x-superadmin.ui.empty title="Belum ada faktor"><x-slot:icon><x-lucide-flask-conical /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.emission-factors.create')" variant="primary" size="sm">Tambah faktor</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
        @else
            <x-superadmin.ui.panel :bleed="true">
                <div class="divide-y divide-line">
                    <div class="flex items-center gap-2 px-4 py-2 text-[12px] text-ink-muted"><span class="flex-1">Satuan</span><span class="w-24 text-right">Nilai</span><span class="hidden w-36 sm:block">Sumber</span><span class="w-16 text-right">Aksi</span></div>
                    @foreach($factors as $f)<div class="flex items-center gap-2 px-4 py-2.5 hover:bg-sage-50/40"><span class="flex-1 truncate text-[13px] font-medium text-pine-900">{{ $f->unit_name }}</span><span class="w-24 text-right text-[12px] tabular-nums text-pine-900">{{ \App\Support\Number::emission($f->ef_value) }}</span><span class="hidden w-36 truncate text-[12px] text-ink-muted sm:block">{{ $f->source?->title ?? '—' }}</span><div class="flex w-16 justify-end"><x-superadmin.ui.row-actions :label="$f->unit_name" :edit-route="route('superadmin.emission-factors.edit',$f)" :delete-route="route('superadmin.emission-factors.destroy',$f)" /></div></div>@endforeach
                </div>
            </x-superadmin.ui.panel>
            <div class="flex justify-end">{{ $factors->links() }}</div>
        @endif
    </div>
</x-superadmin.layouts.app>

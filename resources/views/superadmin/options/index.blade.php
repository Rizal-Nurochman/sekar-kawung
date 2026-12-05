<x-superadmin.layouts.app title="Opsi" heading="Opsi">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Opsi']]" /></x-slot:breadcrumbs>
    <x-slot:actions><x-admin.ui.button :href="route('superadmin.options.create')" variant="primary" size="sm"><x-lucide-plus class="size-3.5" /> Tambah</x-admin.ui.button></x-slot:actions>
    <div class="space-y-3">
        <div class="flex items-center gap-2.5">
            <span class="text-[12px] text-ink-muted"><span class="font-semibold tabular-nums text-pine-900">{{ $options->total() }}</span> opsi</span>
            <x-superadmin.ui.search placeholder="Cari opsi" />
        </div>
        @if($options->isEmpty())
            <x-superadmin.ui.panel><x-superadmin.ui.empty title="Belum ada opsi"><x-slot:icon><x-lucide-circle-dot /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.options.create')" variant="primary" size="sm">Tambah opsi</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
        @else
            <x-superadmin.ui.panel :bleed="true">
                <div class="divide-y divide-line">
                    <div class="flex items-center gap-2 px-4 py-2 text-[12px] text-ink-muted"><span class="flex-1">Nama</span><span class="hidden w-24 sm:block">Satuan</span><span class="hidden w-24 text-right sm:block">Nilai</span><span class="w-16 text-right">Aksi</span></div>
                    @foreach($options as $o)<div class="flex items-center gap-2 px-4 py-2.5 hover:bg-sage-50/40"><span class="flex-1 truncate text-[13px] font-medium text-pine-900">{{ $o->description }}</span><span class="hidden w-24 truncate text-[12px] text-ink-muted sm:block">{{ $o->activityUnit?->unit_name ?? '—' }}</span><span class="hidden w-24 text-right text-[12px] tabular-nums text-ink-muted sm:block">@if($o->emissionFactor){{ \App\Support\Number::emission($o->emissionFactor->ef_value) }}@else — @endif</span><div class="flex w-16 justify-end"><x-superadmin.ui.row-actions :label="$o->description" :edit-route="route('superadmin.options.edit',$o)" :delete-route="route('superadmin.options.destroy',$o)" /></div></div>@endforeach
                </div>
            </x-superadmin.ui.panel>
            <div class="flex justify-end">{{ $options->links() }}</div>
        @endif
    </div>
</x-superadmin.layouts.app>

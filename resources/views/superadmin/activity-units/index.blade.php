<x-superadmin.layouts.app title="Satuan" heading="Satuan">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Satuan']]" /></x-slot:breadcrumbs>
    <x-slot:actions><x-admin.ui.button :href="route('superadmin.activity-units.create')" variant="primary" size="sm"><x-lucide-plus class="size-3.5" /> Tambah</x-admin.ui.button></x-slot:actions>
    <div class="space-y-3">
        <div class="flex items-center gap-2.5">
            <span class="text-[12px] text-ink-muted"><span class="font-semibold tabular-nums text-pine-900">{{ $units->total() }}</span> satuan</span>
            <x-superadmin.ui.search placeholder="Cari satuan" />
        </div>
        @if($units->isEmpty())
            <x-superadmin.ui.panel><x-superadmin.ui.empty title="Belum ada satuan"><x-slot:icon><x-lucide-ruler /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.activity-units.create')" variant="primary" size="sm">Tambah satuan</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
        @else
            <x-superadmin.ui.panel :bleed="true">
                <div class="divide-y divide-line">
                    <div class="flex items-center gap-2 px-4 py-2 text-[12px] text-ink-muted"><span class="flex-1">Nama</span><span class="w-16 text-right">Aksi</span></div>
                    @foreach($units as $u)<div class="flex items-center gap-2 px-4 py-2.5 hover:bg-sage-50/40"><span class="flex-1 truncate text-[13px] font-medium text-pine-900">{{ $u->unit_name }}</span><div class="flex w-16 justify-end"><x-superadmin.ui.row-actions :label="$u->unit_name" :edit-route="route('superadmin.activity-units.edit',$u)" :delete-route="route('superadmin.activity-units.destroy',$u)" /></div></div>@endforeach
                </div>
            </x-superadmin.ui.panel>
            <div class="flex justify-end">{{ $units->links() }}</div>
        @endif
    </div>
</x-superadmin.layouts.app>

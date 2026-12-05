<x-superadmin.layouts.app title="Sumber" heading="Sumber">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Sumber']]" /></x-slot:breadcrumbs>
    <x-slot:actions><x-admin.ui.button :href="route('superadmin.sources.create')" variant="primary" size="sm"><x-lucide-plus class="size-3.5" /> Tambah</x-admin.ui.button></x-slot:actions>
    <div class="space-y-3">
        <div class="flex items-center gap-2.5">
            <span class="text-[12px] text-ink-muted"><span class="font-semibold tabular-nums text-pine-900">{{ $sources->total() }}</span> sumber</span>
            <x-superadmin.ui.search placeholder="Cari sumber" />
        </div>
        @if($sources->isEmpty())
            <x-superadmin.ui.panel><x-superadmin.ui.empty title="Belum ada sumber"><x-slot:icon><x-lucide-book-open /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.sources.create')" variant="primary" size="sm">Tambah sumber</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
        @else
            <x-superadmin.ui.panel :bleed="true">
                <div class="divide-y divide-line">
                    <div class="flex items-center gap-2 px-4 py-2 text-[12px] text-ink-muted"><span class="flex-1">Judul</span><span class="hidden w-48 sm:block">Domain</span><span class="w-16 text-right">Aksi</span></div>
                    @foreach($sources as $s)<div class="flex items-center gap-2 px-4 py-2.5 hover:bg-sage-50/40"><span class="flex-1 truncate text-[13px] font-medium text-pine-900">{{ $s->title }}</span><span class="hidden w-48 truncate text-[12px] text-ink-muted sm:block">{{ $s->link_reference ? parse_url($s->link_reference,PHP_URL_HOST) : '—' }}</span><div class="flex w-16 justify-end"><x-superadmin.ui.row-actions :label="$s->title" :edit-route="route('superadmin.sources.edit',$s)" :delete-route="route('superadmin.sources.destroy',$s)" /></div></div>@endforeach
                </div>
            </x-superadmin.ui.panel>
            <div class="flex justify-end">{{ $sources->links() }}</div>
        @endif
    </div>
</x-superadmin.layouts.app>

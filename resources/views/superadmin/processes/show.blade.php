<x-superadmin.layouts.app :title="$process->description" :heading="$process->description">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Skema','url'=>route('superadmin.schemes.index')],['label'=>$scheme->description,'url'=>route('superadmin.schemes.show',$scheme)],['label'=>$boundary->description,'url'=>route('superadmin.boundaries.show',$boundary)],['label'=>$process->description]]" /></x-slot:breadcrumbs>
    <div class="space-y-3">
        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2.5">
                <span class="text-[12px] text-ink-muted"><span class="font-semibold tabular-nums text-pine-900">{{ $activities->total() }}</span> aktivitas</span>
                <x-superadmin.ui.search placeholder="Cari aktivitas" />
            </div>
            <x-admin.ui.button :href="route('superadmin.processes.activities.create',$process)" variant="primary" size="sm"><x-lucide-plus class="size-3.5" /> Tambah aktivitas</x-admin.ui.button>
        </div>
        @if($activities->isEmpty())
            <x-superadmin.ui.panel><x-superadmin.ui.empty title="Belum ada aktivitas"><x-slot:icon><x-lucide-list-checks /></x-slot:icon><x-slot:action><x-admin.ui.button :href="route('superadmin.processes.activities.create',$process)" variant="primary" size="sm">Tambah aktivitas</x-admin.ui.button></x-slot:action></x-superadmin.ui.empty></x-superadmin.ui.panel>
        @else
            @php($canSort = request('q','') === '' && !$activities->hasPages())
            <div x-data="sortableList">
                @if(!$canSort)<p class="text-[11px] text-ink-muted">Hapus filter dan tampilkan semua baris untuk mengurutkan.</p>@endif
                <div data-sortable data-sortable-url="{{ route('superadmin.reorder','activities') }}" data-parent-id="{{ $process->id }}" data-sortable-enabled="{{ $canSort ? 'true' : 'false' }}" class="overflow-hidden rounded-panel border border-line bg-white divide-y divide-line">
                    <div class="flex items-center gap-2 px-3 py-2 text-[12px] text-ink-muted"><span class="w-8"></span><span class="flex-1">Nama</span><span class="hidden w-32 sm:block">Emisi</span><span class="w-16 text-right"></span></div>
                    @foreach($activities as $a)
                        <div data-id="{{ $a->id }}" class="group flex items-center gap-2 px-3 py-2.5 hover:bg-sage-50/40">
                            <button type="button" class="drag-handle flex size-7 shrink-0 items-center justify-center rounded-control text-ink-muted/50 opacity-60 hover:bg-line hover:text-pine-900 group-hover:opacity-100 disabled:opacity-20" @if(!$canSort) disabled @endif aria-label="Geser untuk urutkan" title="Geser untuk urutkan (Alt+panah)"><x-lucide-grip-vertical class="size-4" /></button>
                            <span class="min-w-0 flex-1 truncate text-[13px] font-medium text-pine-900">{{ $a->description }}</span>
                            <span class="hidden w-32 shrink-0 text-[12px] text-ink-muted sm:block">@if($a->options_count>0){{ $a->options_count }} opsi @elseif($a->emissionFactor)<span class="tabular-nums">{{ \App\Support\Number::emission($a->emissionFactor->ef_value) }} kg</span> @else — @endif</span>
                            <div class="flex w-16 shrink-0 justify-end"><x-superadmin.ui.row-actions :label="$a->description" :edit-route="route('superadmin.activities.edit',$a)" :delete-route="route('superadmin.activities.destroy',$a)" /></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex items-center gap-2 text-[11px]"><span x-show="saving" x-cloak class="text-ink-muted">Menyimpan urutan…</span><span x-show="error" x-cloak class="text-red-700" x-text="error"></span></div>
                <p class="sr-only" aria-live="polite" x-ref="live"></p>
            </div>
        @endif
        <div class="flex justify-end">{{ $activities->links() }}</div>
    </div>
</x-superadmin.layouts.app>

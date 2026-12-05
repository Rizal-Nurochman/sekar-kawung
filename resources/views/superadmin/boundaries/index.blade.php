<x-superadmin.layouts.app title="Ruang Lingkup - Konfigurasi" heading="Ruang Lingkup" subheading="Batas sistem di dalam skema.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Ruang Lingkup'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.data-shell
        title="Ruang Lingkup"
        :count="$boundaries->total()"
        count-label="ruang lingkup"
        create-label="Tambah ruang lingkup"
        :create-route="route('superadmin.boundaries.create')"
    >
        @if ($boundaries->isEmpty())
            <x-admin.ui.empty-state
                title="Belum ada ruang lingkup"
                description="Ruang lingkup menandai batas sistem, misalnya kain mentah atau kain batik. Kalkulator memakai urutannya untuk menggabungkan tahap."
            >
                <x-slot:icon>
                    <x-lucide-workflow />
                </x-slot:icon>
                <x-slot:action>
                    <x-admin.ui.button :href="route('superadmin.boundaries.create')" variant="primary" size="sm">Tambah ruang lingkup</x-admin.ui.button>
                </x-slot:action>
            </x-admin.ui.empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Skema</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col" class="w-16 text-right">Urutan</th>
                            <th scope="col" class="w-24"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($boundaries as $boundary)
                            <tr>
                                <td class="text-[13px] text-ink-soft">{{ $boundary->scheme?->description ?? '-' }}</td>
                                <td class="font-medium text-pine-900">{{ $boundary->description }}</td>
                                <td class="cell-num font-normal text-ink-muted">{{ $boundary->sort_order }}</td>
                                <td>
                                    <x-admin.ui.row-actions
                                        :label="$boundary->description"
                                        :edit-route="route('superadmin.boundaries.edit', $boundary)"
                                        :delete-route="route('superadmin.boundaries.destroy', $boundary)"
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-slot:footer>
            {{ $boundaries->links() }}
        </x-slot:footer>
    </x-admin.ui.data-shell>
</x-superadmin.layouts.app>

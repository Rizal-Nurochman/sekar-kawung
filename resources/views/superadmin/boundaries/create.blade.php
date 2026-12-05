<x-superadmin.layouts.app title="Tambah Ruang Lingkup - Konfigurasi" heading="Tambah ruang lingkup" subheading="Tentukan batas sistem di dalam sebuah skema.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Ruang Lingkup', 'url' => route('superadmin.boundaries.index')],
            ['label' => 'Tambah ruang lingkup'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.boundaries.store')" :back-route="route('superadmin.boundaries.index')">
        @include('superadmin.boundaries._form')
    </x-admin.ui.form>
</x-superadmin.layouts.app>

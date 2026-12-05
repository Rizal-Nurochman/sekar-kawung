<x-superadmin.layouts.app title="Tambah Sumber - Konfigurasi" heading="Tambah sumber" subheading="Referensi yang akan disitasi di laporan publik.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Sumber', 'url' => route('superadmin.sources.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.sources.store')" :back-route="route('superadmin.sources.index')">
        <x-admin.ui.panel title="Detail sumber">
            @include('superadmin.sources._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

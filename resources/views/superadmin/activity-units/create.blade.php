<x-superadmin.layouts.app title="Tambah Satuan - Konfigurasi" heading="Tambah satuan" subheading="Satuan untuk kuantitas aktivitas dan opsi.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Satuan aktivitas', 'url' => route('superadmin.activity-units.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.activity-units.store')" :back-route="route('superadmin.activity-units.index')">
        <x-admin.ui.panel title="Detail satuan">
            @include('superadmin.activity-units._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

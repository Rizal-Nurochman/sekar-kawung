<x-superadmin.layouts.app title="Ubah Faktor Emisi - Konfigurasi" heading="Ubah faktor emisi" subheading="{{ $factor->unit_name }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Faktor emisi', 'url' => route('superadmin.emission-factors.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.emission-factors.update', $factor)" method="PUT" :back-route="route('superadmin.emission-factors.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail faktor emisi">
            @include('superadmin.emission-factors._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

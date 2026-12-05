<x-superadmin.layouts.app title="Ubah Satuan - Konfigurasi" heading="Ubah satuan" subheading="{{ $unit->unit_name }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Satuan aktivitas', 'url' => route('superadmin.activity-units.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.activity-units.update', $unit)" method="PUT" :back-route="route('superadmin.activity-units.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail satuan">
            @include('superadmin.activity-units._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

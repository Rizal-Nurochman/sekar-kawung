<x-superadmin.layouts.app title="Ubah Skema - Konfigurasi" heading="Ubah skema" subheading="{{ $scheme->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Skema', 'url' => route('superadmin.schemes.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.schemes.update', $scheme)" method="PUT" :back-route="route('superadmin.schemes.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail skema">
            @include('superadmin.schemes._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

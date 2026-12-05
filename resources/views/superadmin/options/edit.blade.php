<x-superadmin.layouts.app title="Ubah Opsi - Konfigurasi" heading="Ubah opsi" subheading="{{ $option->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Opsi', 'url' => route('superadmin.options.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.options.update', $option)" method="PUT" :back-route="route('superadmin.options.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail opsi">
            @include('superadmin.options._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

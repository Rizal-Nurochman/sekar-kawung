<x-superadmin.layouts.app title="Ubah Ruang Lingkup - Konfigurasi" heading="Ubah ruang lingkup" subheading="{{ $boundary->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Ruang Lingkup', 'url' => route('superadmin.boundaries.index')],
            ['label' => 'Ubah ruang lingkup'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.boundaries.update', $boundary)" method="PUT" :back-route="route('superadmin.boundaries.index')" submit-label="Simpan perubahan">
        @include('superadmin.boundaries._form')
    </x-admin.ui.form>
</x-superadmin.layouts.app>

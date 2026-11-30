<x-admin.layouts.app title="Ubah Ruang Lingkup - Konfigurasi" heading="Ubah ruang lingkup" subheading="{{ $boundary->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Konfigurasi', 'url' => route('admin.config.index')],
            ['label' => 'Ruang Lingkup', 'url' => route('admin.config.boundaries.index')],
            ['label' => 'Ubah ruang lingkup'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('admin.config.boundaries.update', $boundary)" method="PUT" :back-route="route('admin.config.boundaries.index')" submit-label="Simpan perubahan">
        @include('admin.config.boundaries._form')
    </x-admin.ui.form>
</x-admin.layouts.app>

<x-superadmin.layouts.app title="Ubah Sumber - Konfigurasi" heading="Ubah sumber" subheading="{{ $source->title }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Sumber', 'url' => route('superadmin.sources.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.sources.update', $source)" method="PUT" :back-route="route('superadmin.sources.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail sumber">
            @include('superadmin.sources._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

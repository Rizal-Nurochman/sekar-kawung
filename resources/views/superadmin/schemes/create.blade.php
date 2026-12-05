<x-superadmin.layouts.app title="Tambah Skema - Konfigurasi" heading="Tambah skema" subheading="Buat jalur produksi baru untuk dihitung.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Skema', 'url' => route('superadmin.schemes.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.schemes.store')" :back-route="route('superadmin.schemes.index')">
        <x-admin.ui.panel title="Detail skema">
            @include('superadmin.schemes._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

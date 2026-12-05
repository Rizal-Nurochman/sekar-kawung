<x-superadmin.layouts.app title="Tambah Faktor Emisi - Konfigurasi" heading="Tambah faktor emisi" subheading="Nilai emisi per satuan untuk dipakai aktivitas atau opsi.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Faktor emisi', 'url' => route('superadmin.emission-factors.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.emission-factors.store')" :back-route="route('superadmin.emission-factors.index')">
        <x-admin.ui.panel title="Detail faktor emisi">
            @include('superadmin.emission-factors._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

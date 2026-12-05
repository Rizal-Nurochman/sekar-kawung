<x-superadmin.layouts.app title="Tambah Aktivitas - Konfigurasi" heading="Tambah aktivitas" subheading="Satu baris inventaris yang diisi di kalkulator.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Aktivitas', 'url' => route('superadmin.activities.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.activities.store')" :back-route="route('superadmin.activities.index')">
        <x-admin.ui.panel title="Detail aktivitas">
            @include('superadmin.activities._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

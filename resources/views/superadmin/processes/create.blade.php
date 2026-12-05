<x-superadmin.layouts.app title="Tambah Proses - Konfigurasi" heading="Tambah proses" subheading="Kelompokkan aktivitas menjadi satu tahap kerja.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Proses', 'url' => route('superadmin.processes.index')],
            ['label' => 'Tambah proses'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.processes.store')" :back-route="route('superadmin.processes.index')">
        @include('superadmin.processes._form')
    </x-admin.ui.form>
</x-superadmin.layouts.app>

<x-superadmin.layouts.app title="Tambah Opsi - Konfigurasi" heading="Tambah opsi" subheading="Pilihan jawaban yang bisa dipasang ke aktivitas.">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Opsi', 'url' => route('superadmin.options.index')],
            ['label' => 'Tambah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.options.store')" :back-route="route('superadmin.options.index')">
        <x-admin.ui.panel title="Detail opsi">
            @include('superadmin.options._form')
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

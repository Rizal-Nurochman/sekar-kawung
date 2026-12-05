<x-superadmin.layouts.app title="Ubah Proses - Konfigurasi" heading="Ubah proses" subheading="{{ $process->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Proses', 'url' => route('superadmin.processes.index')],
            ['label' => 'Ubah proses'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.processes.update', $process)" method="PUT" :back-route="route('superadmin.processes.index')" submit-label="Simpan perubahan">
        @include('superadmin.processes._form')
    </x-admin.ui.form>
</x-superadmin.layouts.app>

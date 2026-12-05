<x-superadmin.layouts.app title="Tambah skema" heading="Tambah skema">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Skema','url'=>route('superadmin.schemes.index')],['label'=>'Tambah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel>
        <x-superadmin.ui.form :action="route('superadmin.schemes.store')" :back-route="route('superadmin.schemes.index')">
            @include('superadmin.schemes._form')
        </x-superadmin.ui.form>
    </x-superadmin.ui.panel>
</x-superadmin.layouts.app>

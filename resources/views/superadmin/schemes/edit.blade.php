<x-superadmin.layouts.app title="Ubah skema" :heading="'Ubah: '.$scheme->description">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Skema','url'=>route('superadmin.schemes.index')],['label'=>'Ubah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel>
        <x-superadmin.ui.form :action="route('superadmin.schemes.update',$scheme)" method="PUT" :back-route="route('superadmin.schemes.index')" submit-label="Simpan perubahan">
            @include('superadmin.schemes._form')
        </x-superadmin.ui.form>
    </x-superadmin.ui.panel>
</x-superadmin.layouts.app>

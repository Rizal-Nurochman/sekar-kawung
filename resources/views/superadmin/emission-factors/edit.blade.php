<x-superadmin.layouts.app title="Ubah faktor" heading="Ubah faktor">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Faktor emisi','url'=>route('superadmin.emission-factors.index')],['label'=>'Ubah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.emission-factors.update',$factor)" method="PUT" :back-route="route('superadmin.emission-factors.index')" submit-label="Simpan perubahan"><div class="max-w-[520px] space-y-4">@include('superadmin.emission-factors._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

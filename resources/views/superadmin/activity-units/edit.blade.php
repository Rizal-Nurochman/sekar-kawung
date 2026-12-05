<x-superadmin.layouts.app title="Ubah satuan" heading="Ubah satuan">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Satuan','url'=>route('superadmin.activity-units.index')],['label'=>'Ubah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.activity-units.update',$unit)" method="PUT" :back-route="route('superadmin.activity-units.index')" submit-label="Simpan perubahan"><div class="max-w-[520px] space-y-4">@include('superadmin.activity-units._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

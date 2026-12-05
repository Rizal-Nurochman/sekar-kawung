<x-superadmin.layouts.app title="Ubah opsi" heading="Ubah opsi">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Opsi','url'=>route('superadmin.options.index')],['label'=>'Ubah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.options.update',$option)" method="PUT" :back-route="route('superadmin.options.index')" submit-label="Simpan perubahan"><div class="max-w-[520px] space-y-4">@include('superadmin.options._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

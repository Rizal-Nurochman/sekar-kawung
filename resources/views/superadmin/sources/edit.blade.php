<x-superadmin.layouts.app title="Ubah sumber" heading="Ubah sumber">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Sumber','url'=>route('superadmin.sources.index')],['label'=>'Ubah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.sources.update',$source)" method="PUT" :back-route="route('superadmin.sources.index')" submit-label="Simpan perubahan"><div class="max-w-[520px] space-y-4">@include('superadmin.sources._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

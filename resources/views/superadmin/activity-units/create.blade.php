<x-superadmin.layouts.app title="Tambah satuan" heading="Tambah satuan">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Satuan','url'=>route('superadmin.activity-units.index')],['label'=>'Tambah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.activity-units.store')" :back-route="route('superadmin.activity-units.index')"><div class="max-w-[520px] space-y-4">@include('superadmin.activity-units._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

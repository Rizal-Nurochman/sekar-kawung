<x-superadmin.layouts.app title="Tambah sumber" heading="Tambah sumber">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Sumber','url'=>route('superadmin.sources.index')],['label'=>'Tambah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.sources.store')" :back-route="route('superadmin.sources.index')"><div class="max-w-[520px] space-y-4">@include('superadmin.sources._form')</div></x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

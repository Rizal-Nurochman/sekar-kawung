<x-superadmin.layouts.app title="Tambah proses" heading="Tambah proses">
    <x-slot:breadcrumbs><x-admin.ui.breadcrumbs :items="[['label'=>'Dashboard','url'=>route('superadmin.dashboard')],['label'=>'Skema','url'=>route('superadmin.schemes.index')],['label'=>$scheme->description,'url'=>route('superadmin.schemes.show',$scheme)],['label'=>$boundary->description,'url'=>route('superadmin.boundaries.show',$boundary)],['label'=>'Tambah']]" /></x-slot:breadcrumbs>
    <x-superadmin.ui.panel><x-superadmin.ui.form :action="route('superadmin.boundaries.processes.store',$boundary)" :back-route="route('superadmin.boundaries.show',$boundary)">@include('superadmin.processes._form')</x-admin.ui.form></x-superadmin.ui.panel>
</x-superadmin.layouts.app>

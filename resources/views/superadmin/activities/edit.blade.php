<x-superadmin.layouts.app title="Ubah Aktivitas - Konfigurasi" heading="Ubah aktivitas" subheading="{{ $activity->description }}">
    <x-slot:breadcrumbs>
        <x-admin.ui.breadcrumbs :items="[
            ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
            ['label' => 'Aktivitas', 'url' => route('superadmin.activities.index')],
            ['label' => 'Ubah'],
        ]" />
    </x-slot:breadcrumbs>

    <x-admin.ui.form :action="route('superadmin.activities.update', $activity)" method="PUT" :back-route="route('superadmin.activities.index')" submit-label="Simpan perubahan">
        <x-admin.ui.panel title="Detail aktivitas">
            @include('superadmin.activities._form')
        </x-admin.ui.panel>

        <x-admin.ui.panel title="Opsi aktivitas" description="Aktivitas dengan opsi memakai faktor emisi dari opsi yang dipilih.">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-[13px] text-ink-muted">
                    {{ $activity->options->count() }} opsi terpasang.
                </p>
                <x-admin.ui.button :href="route('superadmin.activity-options.edit', $activity)" size="sm">
                    <x-lucide-list-checks />
                    Atur opsi
                </x-admin.ui.button>
            </div>
        </x-admin.ui.panel>
    </x-admin.ui.form>
</x-superadmin.layouts.app>

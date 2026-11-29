<form method="POST" action="{{ route('calculator.start') }}">
    @csrf

    <x-landing.scheme-select
        id="scheme-picker"
        :schemes="$schemes"
        :selected="$selectedSchemeId ?? null"
        variant="compact"
        :submit-on-change="true"
        confirm-message="Isian yang sudah tersimpan akan dihapus dan diganti dengan skema yang baru."
    />
</form>

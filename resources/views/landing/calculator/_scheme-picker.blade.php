@php
    $isCustomModeVar = $isCustomMode ?? false;
    $confirmMsg = $customConfirmMessage ?? ($isCustomModeVar
        ? 'Isian kustom akan disimpan dan bisa dipulihkan saat kembali ke Kustom.'
        : 'Isian yang sudah tersimpan akan dihapus dan diganti dengan skema yang baru.');
@endphp
<form method="POST" action="{{ route('calculator.start') }}">
    @csrf

    <x-landing.scheme-select
        id="scheme-picker"
        :schemes="$schemes"
        :selected="$selectedSchemeId ?? null"
        variant="compact"
        :submit-on-change="true"
        :confirm-message="$confirmMsg"
    />
</form>

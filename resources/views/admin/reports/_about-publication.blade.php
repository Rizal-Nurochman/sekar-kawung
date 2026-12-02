@php
    $publication = $boundary['aboutPublication'];
    $isPublishedHere = $publication && (int) $publication->sustainability_report_id === (int) $report->id;
    $isSelected = $selectedAboutBoundary === (int) $boundary['id'];
    $publicationId = 'about-publication-'.$boundary['id'];
@endphp

@if ($boundary['filled'] > 0 || $publication)
    <div id="{{ $publicationId }}" class="mt-4 rounded-panel border border-line bg-white px-4 py-3">
        @if ($isPublishedHere)
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-medium text-pine-900">Ditampilkan di Tentang · {{ $publication->basis }}</p>
                <form method="POST" action="{{ route('admin.reports.about.destroy', [$report, $boundary['id']]) }}">
                    @csrf
                    @method('DELETE')
                    <x-admin.ui.button type="submit" size="sm">Sembunyikan dari Tentang</x-admin.ui.button>
                </form>
            </div>
        @elseif ($publication)
            <p class="text-sm text-ink-soft">Halaman Tentang sedang menampilkan hasil dari laporan lain.</p>
        @endif

        @if ($boundary['filled'] > 0)
            <details class="py-1" @if ($isSelected && $errors->any()) open @endif>
                <summary class="w-fit cursor-pointer text-sm font-semibold text-pine-900 underline underline-offset-4">
                    {{ $isPublishedHere ? 'Perbarui tampilan di Tentang' : 'Tampilkan di Tentang' }}
                </summary>
                <form method="POST" action="{{ route('admin.reports.about.update', [$report, $boundary['id']]) }}" class="mt-4 max-w-lg space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1.5">
                        <label for="{{ $publicationId }}-basis" class="block text-sm font-medium text-pine-900">Dasar perhitungan</label>
                        <input id="{{ $publicationId }}-basis" name="basis" type="text" required maxlength="255" class="control"
                            placeholder="Contoh: 1 batch (50 kg kain)"
                            value="{{ $isSelected ? old('basis', $isPublishedHere ? $publication->basis : '') : ($isPublishedHere ? $publication->basis : '') }}"
                            @if ($isSelected && $errors->has('basis')) aria-invalid="true" aria-describedby="{{ $publicationId }}-basis-error" @endif>
                        @if ($isSelected && $errors->has('basis'))
                            <p id="{{ $publicationId }}-basis-error" class="text-sm text-red-700">{{ $errors->first('basis') }}</p>
                        @endif
                    </div>
                    <label class="flex items-start gap-2 text-sm leading-5 text-pine-900">
                        <input name="reviewed" value="1" type="checkbox" required class="mt-0.5"
                            @checked($isSelected && old('reviewed'))
                            @if ($isSelected && $errors->has('reviewed')) aria-invalid="true" aria-describedby="{{ $publicationId }}-review-error" @endif>
                        <span>Saya sudah meninjau kelengkapan data, faktor emisi, dan dasar perhitungan.</span>
                    </label>
                    @if ($isSelected && $errors->has('reviewed'))
                        <p id="{{ $publicationId }}-review-error" class="text-sm text-red-700">{{ $errors->first('reviewed') }}</p>
                    @endif
                    @if ($isSelected && $errors->has('publication'))
                        <p class="text-sm text-red-700" role="alert">{{ $errors->first('publication') }}</p>
                    @endif
                    <x-admin.ui.button type="submit" size="sm" variant="primary">
                        {{ $publication ? 'Perbarui angka publik' : 'Publikasikan subtotal' }}
                    </x-admin.ui.button>
                </form>
            </details>
        @endif
    </div>
@endif

<div class="space-y-4">
    <x-admin.ui.field label="Skema" name="scheme_id" required>
        <select id="scheme_id" name="scheme_id" required class="control" @error('scheme_id') aria-invalid="true" aria-describedby="scheme_id-error" @enderror>
            <option value="">Pilih skema</option>
            @foreach ($schemes as $scheme)
                <option value="{{ $scheme->id }}" @selected((string) old('scheme_id', $boundary->scheme_id ?? '') === (string) $scheme->id)>{{ $scheme->description }}</option>
            @endforeach
        </select>
    </x-admin.ui.field>

    <x-admin.ui.field label="Deskripsi" name="description" required hint="Contoh: Proses Produksi dari Biji Kapas Sampai Jadi Kain">
        <input id="description" name="description" type="text" value="{{ old('description', $boundary->description ?? '') }}" required maxlength="255" class="control" @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>
    </x-admin.ui.field>

    <x-admin.ui.field label="Urutan" name="sort_order" required hint="Kalkulator menggabungkan tahap dengan urutan lebih kecil atau sama">
        <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $boundary->sort_order ?? 0) }}" required class="control w-32 tabular-nums" @error('sort_order') aria-invalid="true" aria-describedby="sort_order-error" @enderror>
    </x-admin.ui.field>

    <fieldset class="space-y-4 border-t border-line pt-4">
        <legend class="pr-2 text-sm font-semibold text-pine-900">Kartu halaman Tentang</legend>

        <x-admin.ui.field label="Judul produk" name="about_title">
            <input id="about_title" name="about_title" type="text" value="{{ old('about_title', $boundary->about_title ?? '') }}" maxlength="255" class="control">
        </x-admin.ui.field>

        <x-admin.ui.field label="Ruang lingkup publik" name="about_scope" hint="Contoh: Dari Benang hingga Kain">
            <input id="about_scope" name="about_scope" type="text" value="{{ old('about_scope', $boundary->about_scope ?? '') }}" maxlength="255" class="control">
        </x-admin.ui.field>

        <x-admin.ui.field label="Ringkasan publik" name="about_summary">
            <textarea id="about_summary" name="about_summary" rows="3" maxlength="2000" class="control">{{ old('about_summary', $boundary->about_summary ?? '') }}</textarea>
        </x-admin.ui.field>
    </fieldset>
</div>

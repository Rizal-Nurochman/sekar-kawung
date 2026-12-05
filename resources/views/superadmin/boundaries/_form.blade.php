<div class="space-y-4 max-w-[520px]">
    @isset($scheme)<p class="text-[12px] text-ink-muted">Skema <span class="font-medium text-pine-900">{{ $scheme->description }}</span></p>
    @else<x-admin.ui.field label="Skema" name="scheme_id" required><select id="scheme_id" name="scheme_id" required class="control" @error('scheme_id') aria-invalid="true" @enderror><option value="">Pilih skema</option>@foreach($schemes as $sch)<option value="{{ $sch->id }}" @selected((string) old('scheme_id',$boundary->scheme_id ?? '') === (string) $sch->id)>{{ $sch->description }}</option>@endforeach</select></x-admin.ui.field>@endisset
    <x-admin.ui.field label="Nama" name="description" required>
        <input id="description" name="description" type="text" value="{{ old('description', $boundary->description ?? '') }}" required maxlength="255" class="control" @error('description') aria-invalid="true" @enderror>
    </x-admin.ui.field>
    <details class="rounded-control border border-line bg-white px-3 py-2.5">
        <summary class="cursor-pointer text-[12px] font-medium text-pine-900">Detail publik</summary>
        <div class="mt-3 space-y-3">
            <x-admin.ui.field label="Judul" name="about_title"><input id="about_title" name="about_title" type="text" value="{{ old('about_title',$boundary->about_title ?? '') }}" maxlength="255" class="control"></x-admin.ui.field>
            <x-admin.ui.field label="Lingkup" name="about_scope"><input id="about_scope" name="about_scope" type="text" value="{{ old('about_scope',$boundary->about_scope ?? '') }}" maxlength="255" class="control"></x-admin.ui.field>
            <x-admin.ui.field label="Ringkasan" name="about_summary"><textarea id="about_summary" name="about_summary" rows="3" maxlength="2000" class="control">{{ old('about_summary',$boundary->about_summary ?? '') }}</textarea></x-admin.ui.field>
        </div>
    </details>
</div>

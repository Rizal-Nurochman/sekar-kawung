<div class="space-y-4 max-w-[480px]">
    <x-admin.ui.field label="Nama" name="description" required>
        <input id="description" name="description" type="text" value="{{ old('description', $scheme->description ?? '') }}" required maxlength="255" class="control" @error('description') aria-invalid="true" @enderror>
    </x-admin.ui.field>
    <x-admin.ui.field label="Urutan" name="sort_order">
        <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $scheme->sort_order ?? 0) }}" class="control w-24 tabular-nums" @error('sort_order') aria-invalid="true" @enderror>
    </x-admin.ui.field>
</div>

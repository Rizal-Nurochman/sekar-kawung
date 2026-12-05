<div class="space-y-4 max-w-[480px]">
    @isset($boundary)<p class="text-[12px] text-ink-muted">Boundary <span class="font-medium text-pine-900">{{ $boundary->description }}</span></p>
    @else<x-admin.ui.field label="Boundary" name="boundary_id" required><select id="boundary_id" name="boundary_id" required class="control" @error('boundary_id') aria-invalid="true" @enderror><option value="">Pilih boundary</option>@foreach($boundaries as $b)<option value="{{ $b->id }}" @selected((string) old('boundary_id',$process->boundary_id ?? '') === (string) $b->id)>{{ $b->description }}</option>@endforeach</select></x-admin.ui.field>@endisset
    <x-admin.ui.field label="Nama" name="description" required>
        <input id="description" name="description" type="text" value="{{ old('description',$process->description ?? '') }}" required maxlength="255" class="control" @error('description') aria-invalid="true" @enderror>
    </x-admin.ui.field>
</div>

<div class="space-y-4 max-w-[600px]" x-data="{filter:'', count: {{ count(array_map('intval',(array)(isset($selectedOptionIds) ? $selectedOptionIds : (old('option_ids') ?? [])))) }}}">
    @isset($process)<p class="text-[12px] text-ink-muted">Proses <span class="font-medium text-pine-900">{{ $process->description }}</span></p>
    @else<x-admin.ui.field label="Proses" name="process_id" required><select id="process_id" name="process_id" required class="control"><option value="">Pilih proses</option>@foreach($processes as $p)<option value="{{ $p->id }}" @selected((string) old('process_id',$activity->process_id ?? '') === (string) $p->id)>{{ $p->description }}</option>@endforeach</select></x-admin.ui.field>@endisset

    <x-admin.ui.field label="Nama" name="description" required>
        <input id="description" name="description" type="text" value="{{ old('description',$activity->description ?? '') }}" required maxlength="255" class="control" @error('description') aria-invalid="true" @enderror>
    </x-admin.ui.field>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-admin.ui.field label="Satuan" name="activity_unit_id"><select id="activity_unit_id" name="activity_unit_id" class="control"><option value="">Tanpa satuan</option>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected((string) old('activity_unit_id',$activity->activity_unit_id ?? '') === (string) $unit->id)>{{ $unit->unit_name }}</option>@endforeach</select></x-admin.ui.field>
        <x-admin.ui.field label="Faktor emisi" name="emission_factor_id"><select id="emission_factor_id" name="emission_factor_id" class="control"><option value="">Tanpa faktor</option>@foreach($factors as $factor)<option value="{{ $factor->id }}" @selected((string) old('emission_factor_id',$activity->emission_factor_id ?? '') === (string) $factor->id)>{{ $factor->unit_name }} ({{ $factor->ef_value }})</option>@endforeach</select></x-admin.ui.field>
    </div>

    @isset($options)
    @php $sel = array_map('intval',(array)(isset($selectedOptionIds) ? $selectedOptionIds : (old('option_ids') ?? []))); @endphp
    <fieldset class="space-y-3 border-t border-line pt-4">
        <div class="flex items-center justify-between">
            <legend class="text-[12px] font-semibold text-pine-900">Opsi</legend>
            <div class="flex items-center gap-2">
                <span class="text-[11px] text-ink-muted"><span x-text="count"></span> dipilih</span>
                <input x-model="filter" type="text" placeholder="Filter" class="h-7 w-32 rounded-control border border-line-strong bg-white px-2.5 text-[12px] focus:outline-none focus:ring-2 focus:ring-pine-900/10" />
            </div>
        </div>
        @if($options->isEmpty())
            <p class="text-[12px] text-ink-muted">Belum ada opsi.</p>
        @else
            <div class="max-h-[300px] overflow-y-auto rounded-control border border-line bg-white p-1">
                @foreach($options as $opt)
                    <label x-show="filter === '' || $el.dataset.search.includes(filter.toLowerCase())" data-search="{{ \Illuminate\Support\Str::lower($opt->description) }}" class="flex items-start gap-2 rounded px-2 py-1.5 hover:bg-sage-50/60">
                        <input type="checkbox" name="option_ids[]" value="{{ $opt->id }}" @checked(in_array($opt->id,$sel,true)) @change="count = $el.closest('fieldset').querySelectorAll('input[name=&quot;option_ids[]&quot;]:checked').length" class="mt-0.5 size-3.5 rounded border-line text-pine-900">
                        <span class="min-w-0 flex-1"><span class="block text-[12.5px] font-medium text-pine-900">{{ $opt->description }}</span><span class="block text-[11px] text-ink-muted">@if($opt->emissionFactor){{ \App\Support\Number::emission($opt->emissionFactor->ef_value) }} kg @else Tanpa faktor @endif</span></span>
                    </label>
                @endforeach
            </div>
        @endif
    </fieldset>
    @endisset
</div>

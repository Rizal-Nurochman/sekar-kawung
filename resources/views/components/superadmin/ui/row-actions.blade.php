@props([
    'label',
    'editRoute' => null,
    'deleteRoute' => null,
])
@php $confirm = $label.' akan dihapus dan tidak dapat dikembalikan.'; @endphp
<div class="flex items-center justify-end gap-0.5">
    @if($editRoute)
        <a href="{{ $editRoute }}" title="Ubah {{ $label }}" aria-label="Ubah {{ $label }}"
           class="inline-flex size-7 items-center justify-center rounded-control text-ink-muted/70 transition hover:bg-line/70 hover:text-pine-900">
            <x-lucide-pencil class="size-3.5" />
        </a>
    @endif
    @if($deleteRoute)
        <form method="POST" action="{{ $deleteRoute }}"
              x-data
              @submit.prevent="$store.confirm ? $store.confirm.submit($event, {title: 'Hapus data ini?', description: @js($confirm), confirmLabel: 'Hapus', icon: 'trash', tone: 'danger'}) : $el.submit()">
            @csrf @method('DELETE')
            <button type="submit" title="Hapus {{ $label }}" aria-label="Hapus {{ $label }}"
                    class="inline-flex size-7 items-center justify-center rounded-control text-red-600/70 transition hover:bg-red-50 hover:text-red-700">
                <x-lucide-trash-2 class="size-3.5" />
            </button>
        </form>
    @endif
</div>

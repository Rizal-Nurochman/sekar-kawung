<x-admin.layouts.app title="Gambar - Admin Sekar Kawung" heading="Gambar" subheading="Kelola Gambar untuk tiap Ruang Lingkup">
    <x-admin.ui.panel class="mt-4" flush>
        @if ($boundaries->isEmpty())
            <x-admin.ui.empty-state
                title="Belum ada ruang lingkup"
                description="Data master ruang lingkup belum tersedia."
            >
                <x-slot:icon>
                    <x-lucide-image class="size-5" />
                </x-slot:icon>
            </x-admin.ui.empty-state>
        @else
            <div
                class="hidden overflow-x-auto md:block"
                x-data="boundaryImagesTable()"
            >
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Ruang lingkup</th>
                            <th scope="col">Gambar</th>
                            <th scope="col" class="w-[200px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($boundaries as $boundary)
                            <tr x-data="boundaryImageRow({{ $boundary->id }})">
                                <td class="max-w-[20rem]">
                                    <p class="truncate text-[13.5px] font-semibold text-pine-900">{{ $boundary->description }}</p>
                                    <p class="mt-0.5 truncate text-xs text-ink-muted" x-text="fileName ? fileName : (@js($boundary->image_path ? 'Terpasang' : 'Belum ada gambar'))">{{ $boundary->image_path ? 'Terpasang' : 'Belum ada gambar' }}</p>
                                    <p x-show="previewUrl" x-cloak class="mt-1 text-xs font-medium text-amber-700">Preview · belum disimpan</p>
                                </td>
                                <td>
                                    <div class="size-[64px] overflow-hidden rounded-control border border-line bg-foam-50">
                                        <template x-if="previewUrl">
                                            <img :src="previewUrl" alt="Pratinjau" class="size-full object-cover">
                                        </template>
                                        <template x-if="! previewUrl">
                                            <div class="size-full">
                                                @if ($boundary->image_path)
                                                    <img src="{{ $boundary->imageUrl() }}" alt="{{ $boundary->description }}" class="size-full object-cover" loading="lazy" decoding="async">
                                                @else
                                                    <div class="flex size-full items-center justify-center">
                                                        <x-lucide-image class="size-4 text-ink-muted/50" />
                                                    </div>
                                                @endif
                                            </div>
                                        </template>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-col gap-2">
                                        <input
                                            id="image-{{ $boundary->id }}"
                                            x-ref="fileInput"
                                            name="image_{{ $boundary->id }}"
                                            type="file"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                            class="sr-only"
                                            :form="'form-' + {{ $boundary->id }}"
                                            x-on:change="onChange($event)"
                                        >

                                        <div class="flex flex-wrap items-center gap-2">
                                            <label
                                                for="image-{{ $boundary->id }}"
                                                class="inline-flex h-8 cursor-pointer items-center justify-center gap-1.5 rounded-control border border-line-strong bg-white px-3 text-[13px] font-medium text-pine-900 transition-colors hover:border-pine-900/30 hover:bg-sage-50"
                                            >
                                                <x-lucide-image-plus class="size-3.5" />
                                                Pilih gambar
                                            </label>

                                            <form
                                                :id="'form-' + {{ $boundary->id }}"
                                                method="POST"
                                                action="{{ route('admin.boundary-images.update', $boundary) }}"
                                                enctype="multipart/form-data"
                                                class="inline-flex items-center gap-1.5"
                                            >
                                                @csrf
                                                @method('PUT')
                                                <x-admin.ui.button type="submit" size="sm" variant="primary" x-show="fileName" x-cloak>Simpan</x-admin.ui.button>
                                                <x-admin.ui.button type="button" size="sm" x-show="previewUrl" x-cloak x-on:click="clearSelection()">Batal</x-admin.ui.button>
                                            </form>

                                            @if ($boundary->image_path)
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.boundary-images.destroy', $boundary) }}"
                                                    x-on:submit.prevent="$store.confirm.submit($event, {
                                                        title: 'Hapus gambar?',
                                                        description: @js($boundary->description.' akan tampil tanpa gambar.'),
                                                        confirmLabel: 'Hapus gambar',
                                                        icon: 'trash',
                                                        tone: 'danger',
                                                    })"
                                                    class="inline-flex"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex h-8 items-center gap-1 rounded-control px-2 text-[13px] font-medium text-ink-muted transition-colors hover:bg-red-50 hover:text-red-700">
                                                        <x-lucide-trash-2 class="size-3.5" />
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @error('image_'.$boundary->id)
                                            <p class="text-[12px] leading-4 text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <ul class="divide-y divide-line md:hidden" x-data="boundaryImagesTable()">
                @foreach ($boundaries as $boundary)
                    <li class="px-4 py-3" x-data="boundaryImageRow({{ $boundary->id }})">
                        <p class="text-[13.5px] font-semibold text-pine-900">{{ $boundary->description }}</p>
                        <p class="mt-0.5 text-xs text-ink-muted" x-text="fileName ? fileName : (@js($boundary->image_path ? 'Terpasang' : 'Belum ada gambar'))">{{ $boundary->image_path ? 'Terpasang' : 'Belum ada gambar' }}</p>
                        <p x-show="previewUrl" x-cloak class="mt-1 text-xs font-medium text-amber-700">Preview · belum disimpan</p>

                        <div class="mt-2.5 flex gap-3">
                            <div class="size-[64px] shrink-0 overflow-hidden rounded-control border border-line bg-foam-50">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Pratinjau" class="size-full object-cover">
                                </template>
                                <template x-if="! previewUrl">
                                    <div class="size-full">
                                        @if ($boundary->image_path)
                                            <img src="{{ $boundary->imageUrl() }}" alt="{{ $boundary->description }}" class="size-full object-cover" loading="lazy" decoding="async">
                                        @else
                                            <div class="flex size-full items-center justify-center">
                                                <x-lucide-image class="size-4 text-ink-muted/50" />
                                            </div>
                                        @endif
                                    </div>
                                </template>
                            </div>
                            <div class="flex flex-col gap-2">
                                <input
                                    :id="'image-m-' + {{ $boundary->id }}"
                                    x-ref="fileInput"
                                    name="image_{{ $boundary->id }}"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="sr-only"
                                    :form="'form-m-' + {{ $boundary->id }}"
                                    x-on:change="onChange($event)"
                                >
                                <label
                                    :for="'image-m-' + {{ $boundary->id }}"
                                    class="inline-flex h-8 w-fit cursor-pointer items-center justify-center gap-1.5 rounded-control border border-line-strong bg-white px-2.5 text-[13px] font-medium text-pine-900 hover:bg-sage-50"
                                >
                                    <x-lucide-image-plus class="size-3.5" />
                                    Pilih gambar
                                </label>

                                <div class="flex items-center gap-1.5">
                                    <form
                                        :id="'form-m-' + {{ $boundary->id }}"
                                        method="POST"
                                        action="{{ route('admin.boundary-images.update', $boundary) }}"
                                        enctype="multipart/form-data"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <x-admin.ui.button type="submit" size="sm" variant="primary" x-show="fileName" x-cloak>Simpan</x-admin.ui.button>
                                        <x-admin.ui.button type="button" size="sm" x-show="previewUrl" x-cloak x-on:click="clearSelection()">Batal</x-admin.ui.button>
                                    </form>

                                    @if ($boundary->image_path)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.boundary-images.destroy', $boundary) }}"
                                            x-on:submit.prevent="$store.confirm.submit($event, {
                                                title: 'Hapus gambar?',
                                                description: @js($boundary->description.' akan tampil tanpa gambar.'),
                                                confirmLabel: 'Hapus gambar',
                                                icon: 'trash',
                                                tone: 'danger',
                                            })"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[12px] font-medium text-red-700 hover:underline">Hapus gambar</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                                @error('image_'.$boundary->id)
                            <p class="mt-2 text-[12px] leading-4 text-red-700">{{ $message }}</p>
                        @enderror
                    </li>
                @endforeach
            </ul>

            <script>
                function boundaryImagesTable() { return {}; }
                function boundaryImageRow() {
                    return {
                        fileName: '',
                        previewUrl: null,
                        onChange(e) {
                            const file = e.target.files?.[0] ?? null;
                            if (! file) {
                                this.fileName = '';
                                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                                this.previewUrl = null;
                                return;
                            }
                            this.fileName = file.name;
                            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                            this.previewUrl = URL.createObjectURL(file);
                        },
                        clearSelection() {
                            this.$refs.fileInput.value = '';
                            this.fileName = '';
                            if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                            this.previewUrl = null;
                        }
                    };
                }
            </script>
        @endif
    </x-admin.ui.panel>
</x-admin.layouts.app>

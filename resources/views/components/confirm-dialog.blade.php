<div
    x-data="confirmDialog"
    x-effect="onOpenChange($store.confirm.open)"
    x-show="$store.confirm.open"
    x-cloak
    x-on:keydown.escape.window="$store.confirm.open && $store.confirm.cancel()"
    x-on:click.self="$store.confirm.cancel()"
    x-transition:enter="transition ease-out-quiet duration-200 motion-reduce:transition-none"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in-quiet duration-150 motion-reduce:transition-none"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4 backdrop-blur-[2px]"
    role="presentation"
>
    <div
        id="confirm-dialog"
        x-show="$store.confirm.open"
        x-on:keydown.tab="trapFocus($event)"
        x-bind:role="$store.confirm.options.tone === 'danger' ? 'alertdialog' : 'dialog'"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-dialog-title"
        aria-describedby="confirm-dialog-description"
        x-transition:enter="transition ease-out-quiet duration-200 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0 translate-y-2 scale-[0.97] motion-reduce:transform-none"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in-quiet duration-150 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-[0.985] motion-reduce:transform-none"
        class="w-full max-w-[26rem] overflow-hidden rounded-panel border border-line bg-white shadow-dialog"
    >
        <div class="flex gap-3.5 px-5 pb-5 pt-5 sm:px-6 sm:pb-6 sm:pt-6">
            <span
                x-show="$store.confirm.open"
                x-transition:enter="transition ease-out-quiet duration-200 delay-75 motion-reduce:transition-none motion-reduce:delay-0"
                x-transition:enter-start="opacity-0 scale-95 motion-reduce:transform-none"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in-quiet duration-100 motion-reduce:transition-none"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95 motion-reduce:transform-none"
                class="relative flex size-10 shrink-0 items-center justify-center rounded-full ring-1 ring-inset"
                x-bind:class="$store.confirm.options.tone === 'danger' ? 'bg-red-50 text-red-700 ring-red-700/15' : 'bg-sage-50 text-sage-600 ring-sage-600/15'"
                aria-hidden="true"
            >
                <span class="absolute -inset-[3px] rounded-full border border-current opacity-[0.08]"></span>

                <x-lucide-trash-2 x-show="$store.confirm.options.icon === 'trash'" class="size-5" />
                <x-lucide-repeat-2 x-show="$store.confirm.options.icon === 'swap'" class="size-5" />
                <x-lucide-rotate-ccw x-show="$store.confirm.options.icon === 'rotate'" class="size-5" />
                <x-lucide-triangle-alert x-show="$store.confirm.options.icon === 'warning'" class="size-5" />
            </span>

            <div class="min-w-0 pt-0.5">
                <h2
                    id="confirm-dialog-title"
                    class="text-[17px] font-semibold leading-6 tracking-tight text-pine-900"
                    x-text="$store.confirm.options.title"
                >Konfirmasi tindakan</h2>

                <p
                    id="confirm-dialog-description"
                    class="mt-1 max-w-[46ch] text-[13.5px] leading-[1.55] text-ink-muted"
                    x-text="$store.confirm.options.description"
                ></p>
            </div>
        </div>

        <div class="flex flex-col gap-2 border-t border-line px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button
                id="confirm-dialog-cancel"
                type="button"
                x-ref="cancel"
                x-on:click="$store.confirm.cancel()"
                class="btn btn-secondary h-10 w-full px-4 transition-[transform,background-color,border-color] duration-150 active:scale-[0.98] motion-reduce:transition-none motion-reduce:active:scale-100 sm:w-auto"
                x-text="$store.confirm.options.cancelLabel"
            >Batal</button>

            <button
                id="confirm-dialog-confirm"
                type="button"
                x-on:click="$store.confirm.accept()"
                class="btn h-10 w-full px-4 transition-[transform,background-color] duration-150 active:scale-[0.98] motion-reduce:transition-none motion-reduce:active:scale-100 sm:w-auto"
                x-bind:class="$store.confirm.options.tone === 'danger' ? 'btn-danger' : 'btn-primary'"
                x-text="$store.confirm.options.confirmLabel"
            >Lanjutkan</button>
        </div>
    </div>
</div>

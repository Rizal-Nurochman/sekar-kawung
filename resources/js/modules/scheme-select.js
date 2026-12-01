export const schemeSelect = (params = {}) => ({
    sections: Array.isArray(params.sections) ? params.sections : [],
    flatOptions: Array.isArray(params.flatOptions) ? params.flatOptions : (Array.isArray(params.options) ? params.options : []),
    options: Array.isArray(params.options) ? params.options : [],
    value: String(params.selected ?? ''),
    submitOnChange: Boolean(params.submitOnChange),
    confirmTitle: params.confirmTitle ?? 'Ganti skema?',
    confirmMessage: params.confirmMessage ?? null,
    open: false,
    active: 0,
    ready: false,

    init() {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        if (!pool.some((option) => String(option.value) === this.value)) {
            this.value = '';
        }

        this.active = this.selectedIndex;
        this.ready = true;
    },

    get selectedIndex() {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        const index = pool.findIndex((option) => String(option.value) === this.value);

        return index >= 0 ? index : 0;
    },

    get selectedName() {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        return pool[this.selectedIndex]?.name ?? 'Semua skema';
    },

    flatIndexFor(sectionId, value) {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        return pool.findIndex((opt) => String(opt.value) === String(value) && (opt.sectionId ? opt.sectionId === sectionId : true));
    },

    toggle() {
        if (this.open) {
            this.close();

            return;
        }

        this.openList();
    },

    openList(index = null) {
        this.active = index === null ? this.selectedIndex : index;
        this.open = true;

        this.$nextTick(() => this.scrollActiveIntoView());
    },

    close() {
        this.open = false;
    },

    move(step) {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        if (pool.length === 0) {
            return;
        }

        this.active = (this.active + step + pool.length) % pool.length;

        this.$nextTick(() => this.scrollActiveIntoView());
    },

    async select(index) {
        const pool = this.flatOptions.length > 0 ? this.flatOptions : this.options;
        const option = pool[index];

        if (! option) {
            return;
        }

        const nextValue = String(option.value);
        const changed = nextValue !== this.value;

        if (! changed) {
            this.close();

            return;
        }

        if (this.confirmMessage) {
            this.close();

            const confirm = window.Alpine?.store?.('confirm');
            const confirmed = confirm
                ? await confirm.ask({
                    title: this.confirmTitle,
                    description: this.confirmMessage,
                    confirmLabel: 'Ganti skema',
                    cancelLabel: 'Batal',
                    tone: 'default',
                    icon: 'swap',
                    opener: this.$refs.trigger,
                })
                : window.confirm(this.confirmMessage);

            if (! confirmed) {
                this.$nextTick(() => this.$refs.trigger?.focus());

                return;
            }
        }

        this.value = nextValue;
        this.close();

        if (this.submitOnChange) {
            this.$nextTick(() => this.$root.closest('form')?.requestSubmit());
        }
    },

    scrollActiveIntoView() {
        const id = `${this.$el.querySelector('[role=\"listbox\"]')?.id}-option-${this.active}`;
        document.getElementById(id)?.scrollIntoView({ block: 'nearest' });
    },

    onKeydown(event) {
        switch (event.key) {
            case 'ArrowDown':
                event.preventDefault();
                this.open ? this.move(1) : this.openList();
                break;

            case 'ArrowUp':
                event.preventDefault();
                this.open ? this.move(-1) : this.openList((this.flatOptions.length || this.options.length) - 1);
                break;

            case 'Home':
                if (! this.open) {
                    return;
                }

                event.preventDefault();
                this.active = 0;
                this.$nextTick(() => this.scrollActiveIntoView());
                break;

            case 'End':
                if (! this.open) {
                    return;
                }

                event.preventDefault();
                const poolEnd = this.flatOptions.length > 0 ? this.flatOptions : this.options;
                this.active = Math.max(poolEnd.length - 1, 0);
                this.$nextTick(() => this.scrollActiveIntoView());
                break;

            case 'Enter':
            case ' ':
                event.preventDefault();

                if (this.open) {
                    this.select(this.active);
                } else {
                    this.openList();
                }

                break;

            case 'Escape':
                if (! this.open) {
                    return;
                }

                event.preventDefault();
                this.close();
                break;

            case 'Tab':
                this.close();
                break;
        }
    },
});

const defaults = {
    title: 'Konfirmasi tindakan',
    description: '',
    confirmLabel: 'Lanjutkan',
    cancelLabel: 'Batal',
    tone: 'default',
    icon: 'rotate',
};

export const confirmDialog = () => ({
    previousOverflow: null,

    onOpenChange(open) {
        if (open) {
            this.previousOverflow = document.documentElement.style.overflow;
            document.documentElement.style.overflow = 'hidden';

            this.$nextTick(() => {
                window.requestAnimationFrame(() => this.$refs.cancel?.focus());
            });

            return;
        }

        if (this.previousOverflow !== null) {
            document.documentElement.style.overflow = this.previousOverflow;
            this.previousOverflow = null;
        }
    },

    trapFocus(event) {
        const focusable = Array.from(
            this.$el.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
            ),
        ).filter((element) => element.getClientRects().length > 0);

        if (focusable.length === 0) {
            event.preventDefault();

            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();

            return;
        }

        if (! event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
});

export const confirmStore = {
    open: false,
    options: { ...defaults },
    resolver: null,
    opener: null,

    /**
     * Open the dialog and resolve once the user confirms or cancels.
     *
     * @param {Object} options
     * @returns {Promise<boolean>}
     */
    ask(options = {}) {
        if (this.resolver) {
            this.resolver(false);
            this.resolver = null;
        }

        const { opener, ...dialogOptions } = options;

        this.opener = opener ?? document.activeElement;
        this.options = {
            ...defaults,
            ...dialogOptions,
            icon: dialogOptions.icon ?? (dialogOptions.tone === 'danger' ? 'warning' : 'rotate'),
        };
        this.open = true;

        return new Promise((resolve) => {
            this.resolver = resolve;
        });
    },

    /**
     * Handle a form submission: ask for confirmation, then submit if confirmed.
     *
     * @param {SubmitEvent} event
     * @param {Object} options
     * @returns {Promise<void>}
     */
    async submit(event, options = {}) {
        event.preventDefault();

        const form = event.target;
        const submitter = event.submitter ?? event.currentTarget;

        if (! form || ! form.submit) {
            return;
        }

        const confirmed = await this.ask(options);

        if (confirmed) {
            form.submit();
        }
    },

    accept() {
        this.finish(true);
    },

    cancel() {
        this.finish(false);
    },

    /**
     * @param {boolean} confirmed
     */
    finish(confirmed) {
        const resolve = this.resolver;
        const opener = this.opener;

        this.resolver = null;
        this.opener = null;
        this.open = false;

        resolve?.(confirmed);

        if (! (opener instanceof HTMLElement)) {
            return;
        }

        window.setTimeout(() => {
            if (! this.open && opener.isConnected) {
                opener.focus({ preventScroll: true });
            }
        }, 170);
    },
};

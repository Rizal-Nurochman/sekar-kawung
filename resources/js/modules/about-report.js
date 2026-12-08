const emptyReport = {
    boundary_id: null,
    number: '',
    title: '',
    scheme: null,
    total_display: '0',
    count: 0,
    stages: [],
    items: [],
    sources: [],
    pdf_url: '#',
};

export const aboutReport = (reports = {}) => ({
    openId: null,
    reports,
    lastReport: null,
    opener: null,
    previousOverflow: null,

    get activeReport() {
        return this.reports[this.openId] ?? this.lastReport ?? emptyReport;
    },

    openReport(id) {
        this.lastReport = this.reports[id] ?? null;
        this.opener = document.activeElement;
        this.openId = id;
        this.previousOverflow = document.documentElement.style.overflow;
        document.documentElement.style.overflow = 'hidden';

        this.$nextTick(() => {
            window.requestAnimationFrame(() => this.$refs.closeButton?.focus());
        });
    },

    closeReport() {
        if (this.openId === null) {
            return;
        }

        this.openId = null;

        if (this.previousOverflow !== null) {
            document.documentElement.style.overflow = this.previousOverflow;
            this.previousOverflow = null;
        }

        window.setTimeout(() => {
            if (this.openId === null && this.opener instanceof HTMLElement && this.opener.isConnected) {
                this.opener.focus({ preventScroll: true });
            }
        }, 170);
    },

    trapFocus(event) {
        const dialog = this.$refs.dialog;

        if (!dialog) {
            return;
        }

        const focusable = Array.from(
            dialog.querySelectorAll(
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

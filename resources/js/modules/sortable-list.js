import Sortable from 'sortablejs';

export function sortableList() {
    return {
        dragging: false,
        saving: false,
        error: null,
        sortable: null,

        init() {
            const container = this.$el.querySelector('[data-sortable]') ?? this.$el;
            const url = container.dataset.sortableUrl;
            const enabled = container.dataset.sortableEnabled !== 'false';
            const rawParentId = container.dataset.parentId;
            const parentId = rawParentId != null && rawParentId !== '' ? Number(rawParentId) : null;

            if (!url || !enabled || container.querySelectorAll('[data-id]').length <= 1) {
                return;
            }

            this.sortable = Sortable.create(container, {
                handle: '.drag-handle',
                animation: 140,
                dataIdAttr: 'data-id',
                ghostClass: 'is-drag-ghost',
                chosenClass: 'is-drag-chosen',
                dragClass: 'is-drag-drag',
                onStart: () => {
                    this.dragging = true;
                    this.error = null;
                    this.$refs?.live && (this.$refs.live.textContent = 'Menggeser urutan');
                },
                onEnd: () => {
                    this.dragging = false;
                    this.saveOrder(container, parentId);
                },
            });

            // Keyboard: Alt+ArrowUp/Down on any handle inside.
            container.addEventListener('keydown', (e) => {
                if (!e.altKey) {
                    return;
                }
                const isHandle = e.target.classList.contains('drag-handle');
                if (!isHandle) {
                    return;
                }
                const row = e.target.closest('[data-id]');
                if (!row) {
                    return;
                }
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prev = row.previousElementSibling;
                    if (prev && prev.hasAttribute('data-id')) {
                        prev.before(row);
                        row.querySelector('.drag-handle')?.focus();
                        this.saveOrder(container, parentId);
                    }
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const next = row.nextElementSibling;
                    if (next && next.hasAttribute('data-id')) {
                        next.after(row);
                        row.querySelector('.drag-handle')?.focus();
                        this.saveOrder(container, parentId);
                    }
                }
            });
        },

        async saveOrder(container, parentId) {
            const ids = [...container.querySelectorAll('[data-id]')]
                .map((el) => Number(el.getAttribute('data-id')))
                .filter((n) => !Number.isNaN(n));

            if (ids.length === 0) {
                return;
            }

            const token =
                document.querySelector('meta[name="csrf-token"]')?.content ?? decodeURIComponent((document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/)?.[1] ?? ''));

            this.saving = true;
            this.error = null;

            try {
                const res = await fetch(container.dataset.sortableUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-XSRF-TOKEN': token,
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ parent_id: parentId, ids }),
                });

                if (!res.ok) {
                    const body = await res.text();
                    let msg = `Status ${res.status}`;
                    try {
                        const j = JSON.parse(body);
                        msg = j.message || JSON.stringify(j.errors) || msg;
                    } catch {
                        if (body) {
                            msg = body.slice(0, 200);
                        }
                    }
                    throw new Error(msg);
                }

                this.$refs?.live && (this.$refs.live.textContent = 'Urutan tersimpan');
            } catch (err) {
                this.error = err?.message ?? 'Gagal menyimpan urutan';
                this.$refs?.live && (this.$refs.live.textContent = `Gagal: ${this.error}`);
                console.error('[sortableList] reorder failed', err);
            } finally {
                this.saving = false;
            }
        },
    };
}

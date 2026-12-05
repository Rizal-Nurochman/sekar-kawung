import Sortable from 'sortablejs';

export function sortableList() {
    return {
        dragging: false,

        init() {
            const container = this.$el.querySelector('[data-sortable]') ?? this.$el;
            const url = container.dataset.sortableUrl;
            const parentId = container.dataset.parentId ?? null;

            if (!url) {
                return;
            }

            Sortable.create(container, {
                handle: '.drag-handle',
                animation: 150,
                dataIdAttr: 'data-id',
                onStart: () => {
                    this.dragging = true;
                },
                onEnd: async () => {
                    this.dragging = false;

                    const ids = [...container.querySelectorAll('[data-id]')]
                        .map((el) => el.getAttribute('data-id'))
                        .filter(Boolean);

                    const token =
                        document.querySelector('meta[name="csrf-token"]')?.content ??
                        decodeURIComponent(
                            (document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/)?.[1] ?? ''),
                        );

                    try {
                        const res = await fetch(url, {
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
                            throw new Error(`Reorder failed: ${res.status}`);
                        }
                    } catch (err) {
                        console.error('[sortableList] reorder failed', err);
                    }
                },
            });
        },
    };
}

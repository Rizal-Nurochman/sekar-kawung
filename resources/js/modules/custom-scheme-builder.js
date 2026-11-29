const trimNumber = (value, precision) => {
    const fixed = Number(value).toFixed(precision);
    return fixed.includes('.') ? fixed.replace(/\.?0+$/, '') : fixed;
};

const formatEmission = (value) => trimNumber(Number(value) || 0, 4);

export const customSchemeBuilder = (params = {}) => ({
    library: Array.isArray(params.library) ? params.library : [],
    rows: [],
    searchStates: {}, // uid -> { query, open, activeIndex }
    uidCounter: 0,

    init() {
        const entries = Array.isArray(params.entries) ? params.entries : [];
        // entries from server: [{uid, activity_id, option_id, quantity, sort}]
        // Build id map
        const libById = new Map(this.library.map((a) => [Number(a.id), a]));

        entries.forEach((entry, idx) => {
            const uid = entry.uid ?? `c_${this.uidCounter++}_${idx}`;
            const lib = libById.get(Number(entry.activity_id));
            const row = this.buildRow(uid, lib ?? null, entry.option_id ?? null, entry.quantity ?? 0, entry.sort ?? idx);
            this.rows.push(row);
            this.searchStates[uid] = { query: lib ? lib.description : '', open: false, activeIndex: 0 };
            // Keep counter consistent
            if (typeof uid === 'string') {
                const m = uid.match(/_(\d+)_/);
                if (m) {
                    const n = Number.parseInt(m[1], 10);
                    if (! Number.isNaN(n) && n >= this.uidCounter) {
                        this.uidCounter = n + 1;
                    }
                }
            }
        });

        this.uidCounter = Math.max(this.uidCounter, this.rows.length);
        this.$nextTick(() => this.syncHidden());
    },

    buildRow(uid, lib, optionId, quantity, sort) {
        const optionIdNum = optionId != null && optionId !== '' ? Number(optionId) : null;
        let unit = lib?.unit ?? '';
        let ef = lib?.ef ?? 0;
        let hasOptions = Boolean(lib?.hasOptions);
        let optionsList = lib?.options ?? [];

        if (hasOptions && optionIdNum != null) {
            const opt = optionsList.find((o) => Number(o.id) === optionIdNum);
            if (opt) {
                unit = opt.unit || lib?.unit || '';
                ef = opt.ef ?? lib?.ef ?? 0;
            }
        }

        return {
            uid: String(uid),
            activity_id: lib ? Number(lib.id) : null,
            option_id: optionIdNum,
            quantity: quantity != null && quantity !== '' ? Number(quantity) : 0,
            unit,
            ef,
            processName: lib?.process ?? '',
            hasOptions,
            optionsList,
            isHeritage: Boolean(lib?.isHeritage),
            sort: typeof sort === 'number' ? sort : 0,
            libDescription: lib?.description ?? '',
        };
    },

    get filteredLibrary() {
        // Used per row via method filteredFor(uid)
        return this.library;
    },

    filteredFor(uid) {
        const state = this.searchStates[uid];
        const q = (state?.query ?? '').toLowerCase().trim();
        if (q === '') {
            return this.library;
        }
        return this.library.filter((a) => {
            const hay = `${a.description} ${a.process ?? ''} ${a.unit ?? ''}`.toLowerCase();
            return hay.includes(q);
        });
    },

    addRow() {
        const uid = `c_new_${this.uidCounter++}_${Date.now()}`;
        this.rows.push({
            uid,
            activity_id: null,
            option_id: null,
            quantity: 0,
            unit: '',
            ef: 0,
            processName: '',
            hasOptions: false,
            optionsList: [],
            isHeritage: false,
            sort: this.rows.length,
            libDescription: '',
        });
        this.searchStates[uid] = { query: '', open: true, activeIndex: 0 };
        this.$nextTick(() => this.syncHidden());
    },

    removeRow(uid) {
        this.rows = this.rows.filter((r) => r.uid !== uid);
        delete this.searchStates[uid];
        // Re-sort
        this.rows.forEach((r, idx) => { r.sort = idx; });
        this.$nextTick(() => this.syncHidden());
    },

    moveUp(uid) {
        const idx = this.rows.findIndex((r) => r.uid === uid);
        if (idx <= 0) return;
        const tmp = this.rows[idx - 1];
        this.rows[idx - 1] = this.rows[idx];
        this.rows[idx] = tmp;
        this.rows.forEach((r, i) => { r.sort = i; });
        this.$nextTick(() => this.syncHidden());
    },

    moveDown(uid) {
        const idx = this.rows.findIndex((r) => r.uid === uid);
        if (idx < 0 || idx >= this.rows.length - 1) return;
        const tmp = this.rows[idx + 1];
        this.rows[idx + 1] = this.rows[idx];
        this.rows[idx] = tmp;
        this.rows.forEach((r, i) => { r.sort = i; });
        this.$nextTick(() => this.syncHidden());
    },

    onSearchInput(uid) {
        const state = this.searchStates[uid];
        if (state) {
            state.open = true;
            state.activeIndex = 0;
        }
    },

    comboboxKeydown(event, uid) {
        const state = this.searchStates[uid];
        if (!state) return;
        const filtered = this.filteredFor(uid);
        switch (event.key) {
            case 'ArrowDown':
                event.preventDefault();
                if (!state.open) {
                    state.open = true;
                    return;
                }
                state.activeIndex = Math.min(filtered.length - 1, state.activeIndex + 1);
                break;
            case 'ArrowUp':
                event.preventDefault();
                if (!state.open) {
                    state.open = true;
                    state.activeIndex = filtered.length - 1;
                    return;
                }
                state.activeIndex = Math.max(0, state.activeIndex - 1);
                break;
            case 'Enter':
                event.preventDefault();
                if (!state.open) {
                    state.open = true;
                    return;
                }
                {
                    const item = filtered[state.activeIndex];
                    if (item) this.selectActivity(uid, item);
                }
                break;
            case 'Escape':
                state.open = false;
                break;
        }
    },

    selectActivity(uid, libItem) {
        const row = this.rows.find((r) => r.uid === uid);
        if (!row) return;
        row.activity_id = Number(libItem.id);
        row.hasOptions = Boolean(libItem.hasOptions);
        row.optionsList = libItem.options ?? [];
        row.processName = libItem.process ?? '';
        row.isHeritage = Boolean(libItem.isHeritage);
        row.libDescription = libItem.description ?? '';
        // Reset option
        row.option_id = null;
        row.unit = libItem.unit ?? '';
        row.ef = libItem.ef ?? 0;

        const state = this.searchStates[uid];
        if (state) {
            state.query = libItem.description ?? '';
            state.open = false;
            state.activeIndex = 0;
        }
        this.$nextTick(() => this.syncHidden());
    },

    onOptionChange(row) {
        const optId = row.option_id != null ? Number(row.option_id) : null;
        if (optId == null) {
            // fallback to activity base
            const lib = this.library.find((a) => Number(a.id) === Number(row.activity_id));
            row.unit = lib?.unit ?? '';
            row.ef = lib?.ef ?? 0;
        } else {
            const opt = row.optionsList.find((o) => Number(o.id) === optId);
            if (opt) {
                row.unit = opt.unit || row.unit || '';
                row.ef = opt.ef ?? row.ef;
            }
        }
        this.$nextTick(() => this.syncHidden());
    },

    syncHidden() {
        // For recalculation, no hidden sync needed yet - hidden inputs are x-bound via rows
        this.$dispatch('custom-recalculated');
    },

    rowEmission(row) {
        const qty = Number(row.quantity) || 0;
        if (qty === 0) return 0;
        if (row.hasOptions && (row.option_id == null || row.option_id === '')) return 0;
        const factor = Number(row.ef) || 0;
        return qty * factor;
    },

    get total() {
        return this.rows.reduce((sum, r) => sum + this.rowEmission(r), 0);
    },

    get formattedTotal() {
        return formatEmission(this.total);
    },

    get count() {
        return this.rows.length;
    },

    selectOnFocus(event) {
        try { event.target.select(); } catch (_) {}
    },
});

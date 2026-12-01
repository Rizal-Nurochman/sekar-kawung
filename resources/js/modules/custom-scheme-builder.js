const trimNumber = (value, precision) => {
    const fixed = Number(value).toFixed(precision);
    return fixed.includes('.') ? fixed.replace(/\.?0+$/, '') : fixed;
};

const formatEmission = (value) => trimNumber(Number(value) || 0, 4);

export const customSchemeBuilder = (params = {}) => ({
    libraryFlat: [],
    libraryGroups: [],
    rows: [],
    searchStates: {},
    uidCounter: 0,

    init() {
        const raw = params.library;
        if (Array.isArray(raw)) {
            this.libraryFlat = raw;
            this.libraryGroups = [{ key: 'all', name: 'Semua', count: raw.length, activities: raw, sort: 1 }];
        } else if (raw && typeof raw === 'object') {
            this.libraryFlat = Array.isArray(raw.flat) ? raw.flat : [];
            this.libraryGroups = Array.isArray(raw.groups) ? raw.groups : [];
        }

        const entries = Array.isArray(params.entries) ? params.entries : [];
        const flatById = new Map(this.libraryFlat.map((a) => [Number(a.id), a]));

        entries.forEach((entry, idx) => {
            const uid = entry.uid ?? `c_${this.uidCounter++}_${idx}`;
            const lib = flatById.get(Number(entry.activity_id));
            const row = this.buildRow(uid, lib ?? null, entry.option_id ?? null, entry.quantity ?? 0, entry.sort ?? idx, entry.activity_id);
            this.rows.push(row);
            this.searchStates[uid] = { query: lib ? lib.description : '', open: false, flatIndex: 0, activeGroupKey: null };
        });

        this.uidCounter = Math.max(this.uidCounter, this.rows.length);
        this.$nextTick(() => this.syncHidden());
    },

    buildRow(uid, lib, optionId, quantity, sort, rawActivityId = null) {
        const optionIdNum = optionId != null && optionId !== '' ? Number(optionId) : null;
        let unit = lib?.unit ?? '';
        let ef = lib?.ef ?? 0;
        let hasOptions = Boolean(lib?.hasOptions);
        let optionsList = lib?.options ?? [];
        const isBoolean = Boolean(lib?.is_boolean) || lib?.input_type === 'boolean';

        if (hasOptions && optionIdNum != null) {
            const opt = optionsList.find((o) => Number(o.id) === optionIdNum);
            if (opt) {
                unit = opt.unit || lib?.unit || '';
                ef = opt.ef ?? lib?.ef ?? 0;
            }
        }

        let qty = quantity != null && quantity !== '' ? Number(quantity) : 0;
        if (isBoolean) {
            qty = qty > 0 ? 1 : 0;
        }

        return {
            uid: String(uid),
            activity_id: lib ? Number(lib.id) : (rawActivityId != null ? Number(rawActivityId) : null),
            raw_activity_id: rawActivityId != null ? Number(rawActivityId) : null,
            option_id: optionIdNum,
            quantity: qty,
            unit,
            ef,
            processName: lib?.process ?? lib?.processRaw ?? '',
            processKey: lib?.processKey ?? '',
            hasOptions,
            optionsList,
            isHeritage: Boolean(lib?.isHeritage),
            is_boolean: isBoolean,
            input_type: lib?.input_type ?? (isBoolean ? 'boolean' : 'quantity'),
            sort: typeof sort === 'number' ? sort : 0,
            libDescription: lib?.description ?? '',
        };
    },

    filteredGroupsFor(uid) {
        const state = this.searchStates[uid];
        const q = (state?.query ?? '').toLowerCase().trim();
        if (q === '') return this.libraryGroups;

        const filtered = [];
        for (const group of this.libraryGroups) {
            const matched = group.activities.filter((a) => {
                const hay = `${a.description} ${a.process ?? ''} ${a.unit ?? ''}`.toLowerCase();
                return hay.includes(q);
            });
            if (matched.length > 0) filtered.push({ ...group, activities: matched });
        }

        return filtered;
    },

    // Flatten grouped result for keyboard nav + legacy filteredFor
    filteredFlatFor(uid) {
        return this.filteredGroupsFor(uid).flatMap((g) => g.activities);
    },

    filteredFor(uid) {
        return this.filteredFlatFor(uid);
    },

    // For template: get active flat item
    activeItemFor(uid) {
        const state = this.searchStates[uid];
        if (!state) return null;
        const flat = this.filteredFlatFor(uid);
        return flat[state.flatIndex] ?? null;
    },

    addRow() {
        const uid = `c_new_${this.uidCounter++}_${Date.now()}`;
        this.rows.push({
            uid, activity_id: null, raw_activity_id: null, option_id: null, quantity: 0, unit: '', ef: 0,
            processName: '', processKey: '', hasOptions: false, optionsList: [], isHeritage: false, sort: this.rows.length, libDescription: '',
        });
        this.searchStates[uid] = { query: '', open: true, flatIndex: 0, activeGroupKey: null };
        this.$nextTick(() => this.syncHidden());
    },

    removeRow(uid) {
        this.rows = this.rows.filter((r) => r.uid !== uid);
        delete this.searchStates[uid];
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
            state.flatIndex = 0;
        }
    },

    comboboxKeydown(event, uid) {
        const state = this.searchStates[uid];
        if (!state) return;
        const flat = this.filteredFlatFor(uid);
        switch (event.key) {
            case 'ArrowDown':
                event.preventDefault();
                if (!state.open) { state.open = true; return; }
                state.flatIndex = Math.min(flat.length - 1, state.flatIndex + 1);
                break;
            case 'ArrowUp':
                event.preventDefault();
                if (!state.open) { state.open = true; state.flatIndex = flat.length - 1; return; }
                state.flatIndex = Math.max(0, state.flatIndex - 1);
                break;
            case 'Enter':
                event.preventDefault();
                if (!state.open) { state.open = true; return; }
                { const item = flat[state.flatIndex]; if (item) this.selectActivity(uid, item); }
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
        row.raw_activity_id = Number(libItem.id);
        row.hasOptions = Boolean(libItem.hasOptions);
        row.optionsList = libItem.options ?? [];
        row.processName = libItem.process ?? libItem.processRaw ?? '';
        row.processKey = libItem.processKey ?? '';
        row.isHeritage = Boolean(libItem.isHeritage);
        row.is_boolean = Boolean(libItem.is_boolean) || libItem.input_type === 'boolean';
        row.input_type = libItem.input_type ?? (row.is_boolean ? 'boolean' : 'quantity');
        row.libDescription = libItem.description ?? '';
        row.option_id = null;
        row.unit = libItem.unit ?? '';
        row.ef = libItem.ef ?? 0;
        // Default boolean to 0 (Tidak) when switching to boolean activity
        if (row.is_boolean) {
            row.quantity = 0;
        }

        const state = this.searchStates[uid];
        if (state) {
            state.query = libItem.description ?? '';
            state.open = false;
            state.flatIndex = 0;
        }
        this.$nextTick(() => this.syncHidden());
    },

    onOptionChange(row) {
        const optId = row.option_id != null ? Number(row.option_id) : null;
        if (optId == null) {
            const lib = this.libraryFlat.find((a) => Number(a.id) === Number(row.activity_id));
            row.unit = lib?.unit ?? '';
            row.ef = lib?.ef ?? 0;
        } else {
            const opt = row.optionsList.find((o) => Number(o.id) === optId);
            if (opt) { row.unit = opt.unit || row.unit || ''; row.ef = opt.ef ?? row.ef; }
        }
        this.$nextTick(() => this.syncHidden());
    },

    syncHidden() { this.$dispatch('custom-recalculated'); },

    rowEmission(row) {
        const qty = Number(row.quantity) || 0;
        if (qty === 0) return 0;
        if (row.hasOptions && (row.option_id == null || row.option_id === '')) return 0;
        return qty * (Number(row.ef) || 0);
    },

    get total() { return this.rows.reduce((s, r) => s + this.rowEmission(r), 0); },
    get formattedTotal() { return formatEmission(this.total); },
    get count() { return this.rows.length; },
    selectOnFocus(e) { try { e.target.select(); } catch (_) {} },
});

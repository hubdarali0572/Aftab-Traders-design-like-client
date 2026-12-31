<script>
(function () {
    const PREFIX = 'definition_form_state:';
    const header = document.querySelector('.aftab-fixed-header');
    const isDefinitionPage = header && header.dataset.mainTab === 'definitions';
    let saveTimer = null;
    let restored = false;
    let saveSuspended = false;

    function storageKey() {
        return PREFIX + window.location.pathname;
    }

    function clearAll() {
        saveSuspended = true;
        clearTimeout(saveTimer);
        try {
            Object.keys(sessionStorage)
                .filter(key => key.indexOf(PREFIX) === 0)
                .forEach(key => sessionStorage.removeItem(key));
        } catch (e) {}
    }

    function clearCurrent() {
        saveSuspended = true;
        clearTimeout(saveTimer);
        try {
            sessionStorage.removeItem(storageKey());
        } catch (e) {}
    }

    function contentRoots() {
        const canvas = document.querySelector('.app-workspace-canvas');
        return canvas ? Array.prototype.slice.call(canvas.querySelectorAll('[x-data]')) : [];
    }

    function formFields() {
        const canvas = document.querySelector('.app-workspace-canvas');
        return canvas ? canvas.querySelectorAll('form input, form select, form textarea') : [];
    }

    function rootSignature(el) {
        return String(el.getAttribute('x-data') || '').replace(/\s+/g, ' ').trim().slice(0, 120);
    }

    function shouldSkipStateKey(key) {
        // Never persist/restore server-sourced collections or transient view state.
        // These must always come fresh from the database on page load.
        return key === 'headerTab'
            || key === 'searchTerm'
            || key === 'currentPage'
            || key === 'rows'
            || key === 'showPrintPreview'
            || key === 'printData'
            || key === 'productHighlightIndex'
            || key === 'records'
            || key === 'productOptions'
            || /List$/.test(key)
            || /^raw[A-Z]/.test(key);
    }

    function shouldSkipFieldKey(key) {
        // Colour rates come from saved database values; restoring cached strings
        // would overwrite the formatted rate (e.g. "2" back to "2.00").
        return /^colours\[\d+\]\[rate\]$/.test(String(key || ''));
    }

    function sanitize(value, seen) {
        seen = seen || new WeakSet();
        if (value === null || typeof value === 'string' || typeof value === 'number' || typeof value === 'boolean') {
            return value;
        }
        if (typeof value === 'function' || (typeof Node !== 'undefined' && value instanceof Node)) {
            return undefined;
        }
        if (typeof value !== 'object') {
            return undefined;
        }
        if (seen.has(value)) {
            return undefined;
        }
        seen.add(value);
        if (Array.isArray(value)) {
            return value.map(item => sanitize(item, seen)).filter(item => item !== undefined);
        }
        const out = {};
        Object.keys(value).forEach(key => {
            if (shouldSkipStateKey(key)) {
                return;
            }
            let descriptor = null;
            try {
                descriptor = Object.getOwnPropertyDescriptor(value, key);
            } catch (e) {}
            if (descriptor && (typeof descriptor.get === 'function' || descriptor.writable === false)) {
                return;
            }
            const clean = sanitize(value[key], seen);
            if (clean !== undefined) {
                out[key] = clean;
            }
        });
        return out;
    }

    function componentData(el) {
        return el._x_dataStack && el._x_dataStack[0];
    }

    function captureAlpine() {
        const state = {};
        contentRoots().forEach((el, index) => {
            try {
                const data = componentData(el);
                if (data) {
                    state[index + '|' + rootSignature(el)] = sanitize(data);
                }
            } catch (e) {}
        });
        return state;
    }

    function captureFields() {
        const fields = {};
        formFields().forEach(el => {
            const type = String(el.type || '').toLowerCase();
            if (['hidden', 'submit', 'button', 'reset', 'file'].includes(type)) {
                return;
            }
            const key = el.name || el.id;
            if (!key || key === '_token' || key === '_method' || shouldSkipFieldKey(key)) {
                return;
            }
            if (el.tagName === 'SELECT' && el.multiple) {
                fields[key] = Array.prototype.slice.call(el.selectedOptions).map(option => option.value);
            } else if (type === 'checkbox' || type === 'radio') {
                fields[key] = Boolean(el.checked);
            } else {
                fields[key] = el.value;
            }
        });
        return fields;
    }

    function save() {
        if (!isDefinitionPage || saveSuspended) {
            return;
        }
        try {
            sessionStorage.setItem(storageKey(), JSON.stringify({
                alpine: captureAlpine(),
                fields: captureFields()
            }));
        } catch (e) {}
    }

    function scheduleSave() {
        if (saveSuspended) {
            return;
        }
        clearTimeout(saveTimer);
        saveTimer = setTimeout(save, 100);
    }

    function restore() {
        if (!isDefinitionPage || restored) {
            return;
        }
        restored = true;

        let saved;
        try {
            saved = JSON.parse(sessionStorage.getItem(storageKey()) || 'null');
        } catch (e) {
            clearCurrent();
            return;
        }
        if (!saved) {
            return;
        }

        // Self-heal legacy cache entries that stored server-sourced lists.
        // Those stale lists caused index pages to hide newly saved DB records.
        const alpineState = saved.alpine || {};
        const hasLegacyListState = Object.keys(alpineState).some(signature => {
            const data = alpineState[signature];
            return data && typeof data === 'object' && Object.keys(data).some(shouldSkipStateKey);
        }) || Object.keys(saved.fields || {}).some(shouldSkipFieldKey);
        if (hasLegacyListState) {
            try {
                sessionStorage.removeItem(storageKey());
            } catch (e) {}
            return;
        }

        const fields = saved.fields || {};
        formFields().forEach(el => {
            const type = String(el.type || '').toLowerCase();
            if (['hidden', 'submit', 'button', 'reset', 'file'].includes(type)) {
                return;
            }
            const key = el.name || el.id;
            if (shouldSkipFieldKey(key) || !Object.prototype.hasOwnProperty.call(fields, key)) {
                return;
            }
            const value = fields[key];
            if (el.tagName === 'SELECT' && el.multiple && Array.isArray(value)) {
                Array.prototype.slice.call(el.options).forEach(option => {
                    option.selected = value.indexOf(option.value) !== -1;
                });
                el.dispatchEvent(new Event('change', { bubbles: true }));
            } else if (type === 'checkbox' || type === 'radio') {
                el.checked = Boolean(value);
            } else if (typeof value === 'string' || typeof value === 'number') {
                el.value = String(value);
            }
        });

        contentRoots().forEach((el, index) => {
            const signature = rootSignature(el);
            const data = alpineState[index + '|' + signature] || alpineState[signature];
            if (!data || typeof data !== 'object') {
                return;
            }
            const reactive = componentData(el);
            if (!reactive) {
                return;
            }
            Object.keys(data).forEach(key => {
                if (shouldSkipStateKey(key) || typeof reactive[key] === 'function') {
                    return;
                }
                try {
                    reactive[key] = data[key];
                } catch (e) {}
            });
        });
    }

    window.DefinitionFormState = {
        save: save,
        clear: clearAll,
        clearCurrent: clearCurrent,
        restore: restore
    };

    if (isDefinitionPage) {
        document.addEventListener('input', scheduleSave, true);
        document.addEventListener('change', scheduleSave, true);
        document.addEventListener('click', scheduleSave, true);
        document.addEventListener('submit', clearCurrent, true);
        window.addEventListener('pagehide', save);
        window.addEventListener('beforeunload', save);

        window.addEventListener('alpine:initialized', restore, { once: true });
        document.addEventListener('DOMContentLoaded', function () {
            const root = contentRoots()[0];
            if (window.Alpine && root && root._x_dataStack) {
                restore();
            }
        }, { once: true });
    }

    window.addEventListener('header-tab-changed', function (event) {
        if (event.detail !== 'definitions') {
            clearAll();
        }
    });
})();
</script>

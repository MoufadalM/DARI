(() => {
    const normalize = (value) => String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('fr');
    const popoverIsOpen = (panel) => {
        try { return panel.matches(':popover-open'); } catch { return false; }
    };

    function refresh(select) {
        const wrapper = select?.closest('[data-dari-select]');
        if (!wrapper) return;
        const trigger = wrapper.querySelector('.dari-select-trigger');
        const value = wrapper.querySelector('.dari-select-value');
        const panel = wrapper.querySelector('.dari-select-options');
        const empty = wrapper.querySelector('.dari-select-empty');
        const search = wrapper.querySelector('.dari-select-search');
        const selected = select.options[select.selectedIndex];
        const placeholder = select.dataset.placeholder || wrapper.dataset.placeholder || 'Sélectionner une option';

        trigger.disabled = select.disabled;
        wrapper.classList.toggle('is-disabled', select.disabled);
        wrapper.classList.toggle('has-selection', Boolean(select.value));
        value.textContent = selected?.textContent || placeholder;
        trigger.setAttribute('aria-invalid', select.getAttribute('aria-invalid') === 'true' ? 'true' : 'false');
        panel.replaceChildren();

        [...select.options].filter((option) => option.value !== '').forEach((option) => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'dari-select-option';
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', option.selected ? 'true' : 'false');
            item.disabled = option.disabled;
            item.dataset.value = option.value;
            item.textContent = option.textContent;
            item.addEventListener('click', () => {
                select.removeAttribute('aria-invalid');
                select.value = option.value;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                close(wrapper);
                trigger.focus();
            });
            panel.append(item);
        });

        if (search) search.value = '';
        filterOptions(wrapper);
        empty.textContent = wrapper.dataset.loading === 'true'
            ? (wrapper.dataset.loadingMessage || 'Chargement des options…')
            : (wrapper.dataset.emptyMessage || 'Aucune option disponible');
        wrapper.classList.toggle('is-loading', wrapper.dataset.loading === 'true');
    }

    function filterOptions(wrapper) {
        const search = wrapper.querySelector('.dari-select-search');
        const items = [...wrapper.querySelectorAll('.dari-select-option')];
        const query = normalize(search?.value || '');
        let shown = 0;
        items.forEach((item) => {
            const matches = !query || normalize(item.textContent).includes(query);
            item.hidden = !matches;
            if (matches) shown++;
        });
        const empty = wrapper.querySelector('.dari-select-empty');
        empty.hidden = shown > 0 || wrapper.dataset.loading === 'true';
        if (!items.length || wrapper.dataset.loading === 'true') empty.hidden = false;
    }

    function open(wrapper) {
        if (!wrapper || wrapper.classList.contains('is-disabled')) return;
        closeAll(wrapper);
        const trigger = wrapper.querySelector('.dari-select-trigger');
        const panel = wrapper.querySelector('.dari-select-panel');
        const targetPanelHeight = Math.max(96, Math.min(350, window.innerHeight - 24));
        const rect = trigger.getBoundingClientRect();
        const navBottom = document.querySelector('.nav')?.getBoundingClientRect().bottom || 0;
        const safeTop = Math.max(12, navBottom + 12);
        const spaceBelow = window.innerHeight - rect.bottom;
        const scrollDistance = Math.min(
            Math.max(0, targetPanelHeight + 16 - spaceBelow),
            Math.max(0, rect.top - safeTop),
        );

        if (scrollDistance > 0) {
            window.scrollBy(0, scrollDistance);
        }

        const positionedRect = trigger.getBoundingClientRect();
        const availableBelow = window.innerHeight - positionedRect.bottom - 12;
        const maxPanelHeight = Math.max(96, Math.min(targetPanelHeight, availableBelow));
        panel.style.setProperty('--dari-select-max-height', `${maxPanelHeight}px`);

        if (typeof panel.showPopover === 'function') {
            const width = Math.min(positionedRect.width, window.innerWidth - 24);
            const left = Math.max(12, Math.min(positionedRect.left, window.innerWidth - width - 12));
            panel.style.position = 'fixed';
            panel.style.left = `${left}px`;
            panel.style.right = 'auto';
            panel.style.top = `${positionedRect.bottom + 7}px`;
            panel.style.bottom = 'auto';
            panel.style.width = `${width}px`;
            try { panel.showPopover(); } catch { /* CSS positioning remains as a fallback. */ }
        }
        wrapper.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        panel.setAttribute('aria-hidden', 'false');
        const search = wrapper.querySelector('.dari-select-search');
        if (search) {
            search.focus();
            filterOptions(wrapper);
        } else {
            wrapper.querySelector('.dari-select-options .dari-select-option:not([hidden]):not(:disabled)')?.focus();
        }
    }

    function close(wrapper) {
        if (!wrapper) return;
        wrapper.classList.remove('is-open');
        wrapper.querySelector('.dari-select-trigger')?.setAttribute('aria-expanded', 'false');
        const panel = wrapper.querySelector('.dari-select-panel');
        panel?.setAttribute('aria-hidden', 'true');
        if (popoverIsOpen(panel)) {
            setTimeout(() => {
                if (!wrapper.classList.contains('is-open') && popoverIsOpen(panel)) panel.hidePopover();
            }, 230);
        }
    }

    function closeAll(except = null) {
        document.querySelectorAll('[data-dari-select].is-open').forEach((wrapper) => {
            if (wrapper !== except) close(wrapper);
        });
    }

    function addSearch(wrapper) {
        if (wrapper.querySelector('.dari-select-search-wrap')) return;
        const searchWrap = document.createElement('div');
        searchWrap.className = 'dari-select-search-wrap';
        const input = document.createElement('input');
        input.type = 'search';
        input.className = 'dari-select-search';
        input.placeholder = 'Rechercher…';
        input.autocomplete = 'off';
        input.setAttribute('aria-label', 'Rechercher une option');
        input.addEventListener('input', () => filterOptions(wrapper));
        input.addEventListener('keydown', (event) => {
            const visible = [...wrapper.querySelectorAll('.dari-select-option:not([hidden]):not(:disabled)')];
            if (event.key === 'ArrowDown') { event.preventDefault(); visible[0]?.focus(); }
            if (event.key === 'Enter') { event.preventDefault(); visible[0]?.click(); }
        });
        searchWrap.append(input);
        wrapper.querySelector('.dari-select-panel').prepend(searchWrap);
    }

    function enhance(wrapper) {
        const select = wrapper.querySelector('select');
        const trigger = wrapper.querySelector('.dari-select-trigger');
        if (!select || !trigger || wrapper.dataset.enhanced === 'true') return;
        wrapper.dataset.enhanced = 'true';
        select.setAttribute('aria-hidden', 'true');
        select.tabIndex = -1;
        if (wrapper.dataset.searchable === 'true') addSearch(wrapper);
        const search = wrapper.querySelector('.dari-select-search');
        if (search) {
            search.addEventListener('input', () => filterOptions(wrapper));
            search.addEventListener('keydown', (event) => {
                const visible = [...wrapper.querySelectorAll('.dari-select-option:not([hidden]):not(:disabled)')];
                if (event.key === 'ArrowDown') { event.preventDefault(); visible[0]?.focus(); }
                if (event.key === 'Enter') { event.preventDefault(); visible[0]?.click(); }
            });
        }
        trigger.addEventListener('click', () => wrapper.classList.contains('is-open') ? close(wrapper) : open(wrapper));
        trigger.addEventListener('keydown', (event) => {
            if (['ArrowDown', 'Enter', ' '].includes(event.key)) { event.preventDefault(); open(wrapper); }
        });
        wrapper.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') { event.preventDefault(); close(wrapper); trigger.focus(); }
            if (event.target.classList.contains('dari-select-option') && ['ArrowDown', 'ArrowUp'].includes(event.key)) {
                event.preventDefault();
                const items = [...wrapper.querySelectorAll('.dari-select-option:not([hidden]):not(:disabled)')];
                const direction = event.key === 'ArrowDown' ? 1 : -1;
                items[Math.max(0, Math.min(items.length - 1, items.indexOf(event.target) + direction))]?.focus();
            }
        });
        select.addEventListener('change', () => refresh(select));
        select.addEventListener('invalid', (event) => {
            event.preventDefault();
            select.setAttribute('aria-invalid', 'true');
            trigger.setAttribute('aria-invalid', 'true');
            setTimeout(() => { open(wrapper); (wrapper.querySelector('.dari-select-search') || trigger).focus(); }, 0);
        });
        refresh(select);
    }

    window.DariSelect = {
        refresh,
        setLoading(select, message = 'Chargement…') {
            if (!select) return;
            const wrapper = select.closest('[data-dari-select]');
            wrapper.dataset.loading = 'true';
            wrapper.dataset.loadingMessage = message;
            select.disabled = true;
            select.replaceChildren(new Option(message, '', true, true));
            refresh(select);
        },
        setOptions(select, options, { placeholder, disabled = false, emptyMessage } = {}) {
            if (!select) return;
            const wrapper = select.closest('[data-dari-select]');
            wrapper.dataset.loading = 'false';
            delete wrapper.dataset.loadingMessage;
            if (emptyMessage) wrapper.dataset.emptyMessage = emptyMessage;
            const prompt = placeholder || select.dataset.placeholder || 'Sélectionner une option';
            select.replaceChildren(new Option(prompt, '', true, false));
            options.forEach((option) => select.add(new Option(option.label, option.value, false, false)));
            select.value = '';
            select.disabled = disabled;
            refresh(select);
        },
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-dari-select]').forEach(enhance);
        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-dari-select]')) closeAll();
        });
        window.addEventListener('resize', () => closeAll());
        window.addEventListener('scroll', () => closeAll(), { passive: true });
    });
})();

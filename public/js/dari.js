document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-links');
    toggle?.addEventListener('click', () => nav.classList.toggle('open'));

    const profileMenu = document.querySelector('.nav-profile-menu');
    if (profileMenu) {
        document.addEventListener('click', (event) => {
            if (!profileMenu.contains(event.target)) profileMenu.open = false;
        });

        profileMenu.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && profileMenu.open) {
                profileMenu.open = false;
                profileMenu.querySelector('summary')?.focus();
            }
        });
    }

    const submit = document.querySelector('#search-submit');
    submit?.addEventListener('click', (event) => {
        event.preventDefault();
        const url = new URL(submit.href);
        const transaction = document.querySelector('#search-transaction')?.value;
        const type = document.querySelector('#search-type')?.value;
        const city = document.querySelector('#search-city')?.value.trim();
        if (transaction) url.searchParams.set('transaction', transaction);
        if (type) url.searchParams.set('type', type);
        if (city) url.searchParams.set('city', city);
        window.location.href = url.toString();
    });

    document.querySelectorAll('.region-select').forEach((regionSelect) => {
        const form = regionSelect.closest('[data-city-endpoint]');
        const citySelect = form?.querySelector('.city-select');
        let citiesRequest;
        if (!citySelect) return;

        regionSelect.addEventListener('change', async () => {
            citiesRequest?.abort();
            const placeholder = citySelect.dataset.emptyPlaceholder || citySelect.dataset.placeholder;
            if (!regionSelect.value) {
                DariSelect.setOptions(citySelect, [], { placeholder, disabled: true });
                return;
            }

            DariSelect.setLoading(citySelect, 'Chargement des villes…');
            citiesRequest = new AbortController();
            try {
                const response = await fetch(`${form.dataset.cityEndpoint}/${encodeURIComponent(regionSelect.value)}/villes`, { headers: { Accept: 'application/json' }, signal: citiesRequest.signal });
                if (!response.ok) throw new Error('Chargement impossible');
                const cities = await response.json();
                const hasCities = cities.length > 0;
                DariSelect.setOptions(citySelect, cities.map((city) => ({ value: city.id, label: city.name })), {
                    placeholder: hasCities ? (citySelect.dataset.loadedPlaceholder || placeholder) : 'Aucune ville disponible',
                    disabled: !hasCities,
                    emptyMessage: hasCities ? 'Aucune ville ne correspond à la recherche' : 'Aucune ville disponible pour cette région',
                });
            } catch (error) {
                if (error.name === 'AbortError') return;
                DariSelect.setOptions(citySelect, [], { placeholder: 'Chargement impossible', disabled: true, emptyMessage: 'Réessayez dans un instant' });
            }
        });
    });
});

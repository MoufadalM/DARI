document.addEventListener('DOMContentLoaded', () => {
    const host = document.getElementById('map');
    if (!host || !window.L) {
        return;
    }

    const map = L.map(host).setView([31.8, -7.1], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap',
    }).addTo(map);

    const markers = L.featureGroup().addTo(map);
    const transactionColors = { rent: '#75c9e8', sale: '#ffffff' };
    const transactionNames = { rent: 'À louer', sale: 'À vendre' };
    const statusNames = { available: 'Disponible', rented: 'Loué', sold: 'Vendu' };
    const money = (amount) => Number(amount).toLocaleString('fr-FR') + ' DH';

    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) {
            element.className = className;
        }
        if (text) {
            element.textContent = text;
        }
        return element;
    }

    function loadMarkers() {
        markers.clearLayers();
        const list = document.getElementById('map-list');
        list.replaceChildren(createElement('p', '', 'Chargement…'));

        const url = new URL(host.dataset.markersUrl, window.location.origin);
        const region = document.getElementById('map-region').value;
        const city = document.getElementById('map-city').value;
        if (region) {
            url.searchParams.set('region_id', region);
        }
        if (city) {
            url.searchParams.set('city_id', city);
        }

        fetch(url, { headers: { Accept: 'application/json' } })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Could not load map markers');
                }
                return response.json();
            })
            .then((properties) => {
                list.replaceChildren();

                properties.forEach((property) => {
                    const transaction = property.transaction;
                    const marker = L.circleMarker([property.latitude, property.longitude], {
                        radius: 9,
                        color: transaction === 'sale' ? '#245b7d' : '#ffffff',
                        weight: 2,
                        fillColor: transactionColors[transaction] || '#75c9e8',
                        fillOpacity: 1,
                    }).addTo(markers);

                    const popup = createElement('div', 'map-popup');
                    if (property.images?.length || property.image) {
                        const photo = createElement('img', 'map-popup-photo');
                        photo.src = '/storage/' + (property.images?.[0]?.path || property.image);
                        photo.alt = property.title;
                        popup.append(photo);
                    }

                    const transactionName = transactionNames[transaction] || 'Annonce';
                    const statusName = statusNames[property.status] || property.status;
                    const cityName = property.cityRecord?.name || property.city;
                    popup.append(
                        createElement('b', '', property.title),
                        createElement('span', '', `${transactionName} · ${money(property.price)} · ${property.type}`),
                        createElement('span', '', `${cityName} · ${property.area || '—'} m²`),
                        createElement('span', 'map-status', statusName),
                    );

                    const detailsLink = createElement('a', 'btn btn-primary', 'Voir les détails →');
                    detailsLink.href = '/annonces/' + property.id;
                    popup.append(detailsLink);
                    marker.bindPopup(popup);

                    const row = createElement('a', 'map-item');
                    row.href = '/annonces/' + property.id;
                    row.append(
                        createElement('b', '', property.title),
                        createElement('span', '', `${transactionName} · ${cityName} · ${money(property.price)} · ${statusName}`),
                    );
                    row.addEventListener('mouseenter', () => marker.openPopup());
                    list.append(row);
                });

                if (!properties.length) {
                    list.append(createElement('p', '', 'Aucun bien géolocalisé pour ces filtres.'));
                }
            })
            .catch(() => list.replaceChildren(createElement('p', '', 'Impossible de charger les annonces.')));
    }

    const regionSelect = document.getElementById('map-region');
    const citySelect = document.getElementById('map-city');
    let cityRequest;

    regionSelect.addEventListener('change', async () => {
        cityRequest?.abort();
        if (!regionSelect.value) {
            DariSelect.setOptions(citySelect, [], { placeholder: 'Toutes les villes', disabled: true });
            return;
        }

        DariSelect.setLoading(citySelect, 'Chargement des villes…');
        cityRequest = new AbortController();
        try {
            const response = await fetch(`/regions/${encodeURIComponent(regionSelect.value)}/villes`, {
                headers: { Accept: 'application/json' },
                signal: cityRequest.signal,
            });
            if (!response.ok) {
                throw new Error('Could not load cities');
            }

            const cities = await response.json();
            DariSelect.setOptions(citySelect, cities.map((city) => ({ value: city.id, label: city.name })), {
                placeholder: cities.length ? 'Toutes les villes' : 'Aucune ville disponible',
                disabled: !cities.length,
                emptyMessage: cities.length ? 'Aucune ville ne correspond à la recherche' : 'Aucune ville disponible pour cette région',
            });
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            DariSelect.setOptions(citySelect, [], {
                placeholder: 'Chargement impossible',
                disabled: true,
                emptyMessage: 'Réessayez dans un instant',
            });
        }
    });

    document.getElementById('map-filter').addEventListener('click', loadMarkers);
    document.getElementById('map-reset').addEventListener('click', () => {
        cityRequest?.abort();
        regionSelect.value = '';
        DariSelect.refresh(regionSelect);
        DariSelect.setOptions(citySelect, [], { placeholder: 'Toutes les villes', disabled: true });
        loadMarkers();
        map.setView([31.8, -7.1], 5);
    });

    loadMarkers();
});

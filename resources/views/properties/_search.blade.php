<form class="filter-bar advanced-filter" action="{{ url()->current() }}" method="get" data-city-endpoint="{{ url('/regions') }}">
    <x-select name="region_id" label="Région" placeholder="Toutes les régions" :options="$regions->pluck('name', 'id')" :value="request('region_id')" native-class="region-select" searchable="true" />
    <x-select name="city_id" label="Ville" placeholder="Toutes les villes" :options="$selectedRegion?->cities?->pluck('name', 'id') ?? []" :value="request('city_id')" native-class="city-select" :disabled="!request('region_id')" searchable="true" empty-message="Aucune ville pour cette région" />
    <label>Prix maximum (DH)<input name="max_price" type="number" min="0" step="1000" value="{{ request('max_price') }}" placeholder="Sans limite"></label>
    @if (request()->routeIs('search.rent'))
        <x-select name="type" label="Type de bien" placeholder="Tous les types" :options="['apartment' => 'Appartement', 'house' => 'Maison', 'villa' => 'Villa', 'studio' => 'Studio']" :value="request('type')" />
        <label>Chambres min.<input type="number" name="bedrooms" min="0" value="{{ request('bedrooms') }}"></label>
    @elseif (request()->routeIs('search.land'))
        <label>Surface min. (m²)<input type="number" name="min_area" min="1" value="{{ request('min_area') }}"></label>
    @else
        <x-select name="type" label="Type de bien" placeholder="Tous les types" :options="['apartment' => 'Appartement', 'house' => 'Maison', 'villa' => 'Villa', 'studio' => 'Studio']" :value="request('type')" />
    @endif
    <button class="btn btn-primary">Rechercher <span>→</span></button>
</form>

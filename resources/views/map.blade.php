@extends('layouts.app')
@section('title', 'Carte des annonces — Khadamati')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
    <section class="page-intro"><span class="eyebrow">EXPLOREZ LE MAROC</span><h1>Les annonces <em>sur la carte.</em></h1><p class="map-legend"><span><i class="map-legend-swatch map-legend-rent"></i> À louer</span><span><i class="map-legend-swatch map-legend-sale"></i> À vendre</span></p></section>
    <div class="map-filters">
        <x-select id="map-region" name="map_region" label="Région" placeholder="Toutes les régions" :options="$regions->pluck('name', 'id')" :searchable="true" />
        <x-select id="map-city" name="map_city" label="Ville" placeholder="Toutes les villes" :options="[]" :disabled="true" :searchable="true" empty-message="Aucune ville pour cette région" />
        <button type="button" class="btn btn-outline" id="map-filter">Filtrer la carte</button><button type="button" class="btn btn-quiet" id="map-reset">Réinitialiser</button>
    </div>
    <div class="map-layout"><div id="map" data-markers-url="{{ route('map.markers') }}"></div><aside class="map-sidebar"><span class="eyebrow">BIENS GÉOLOCALISÉS</span><div id="map-list">Chargement…</div></aside></div>
@endsection
@push('scripts')<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="{{ asset('js/map.js') }}"></script>@endpush

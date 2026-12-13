@extends('layouts.app')
@section('title', 'Signaler un problème — DARI')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
    @php($selectedRegion = $regions->firstWhere('id', (int) old('region_id')))
    <section class="form-page"><span class="eyebrow">VOTRE VOIX COMPTE</span><h1>Améliorons le <em>quartier.</em></h1><p>Décrivez le problème observé. Vous pourrez ensuite suivre son traitement dans votre espace.</p>
        <form class="form-card" method="post" enctype="multipart/form-data" action="{{ route('complaints.store') }}" data-city-endpoint="{{ url('/regions') }}">
            @csrf
            <div class="form-grid">
                <label class="wide">Titre du signalement *<input name="title" required value="{{ old('title') }}" placeholder="Ex. Éclairage en panne rue Hassan II"></label>
                <x-select name="category" label="Catégorie" placeholder="Choisir une catégorie" :options="['proprete' => 'Propreté', 'dechets' => 'Déchets', 'voirie' => 'Routes endommagées', 'eclairage' => 'Éclairage public', 'securite' => 'Sécurité', 'espaces_verts' => 'Espaces verts', 'voisinage' => 'Problèmes de voisinage', 'administratif' => 'Problèmes administratifs', 'autre' => 'Autres']" :value="old('category')" :required="true" :searchable="true" />
                <x-select name="region_id" label="Région" placeholder="Sélectionner une région" :options="$regions->pluck('name', 'id')" :value="old('region_id')" native-class="region-select" :required="true" :searchable="true" />
                <x-select name="city_id" label="Ville" placeholder="Choisir d’abord une région" loaded-placeholder="Sélectionner une ville" :options="$selectedRegion?->cities?->pluck('name', 'id') ?? []" :value="old('city_id')" native-class="city-select" :required="true" :disabled="!old('region_id')" :searchable="true" empty-message="Aucune ville pour cette région" />
                <label>Adresse *<input name="address" required value="{{ old('address') }}"></label>
                <label class="wide">Description détaillée *<textarea name="description" rows="5" required>{{ old('description') }}</textarea></label>
                <label class="wide">Photos (jusqu’à 5 photos, 8 Mo chacune)<input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple></label>
                <div class="wide"><label>Localisation (facultatif) — cliquez sur la carte</label><div id="complaint-picker" class="location-picker" data-lat-input="complaint-latitude" data-lng-input="complaint-longitude" data-lat="{{ old('latitude', 31.8) }}" data-lng="{{ old('longitude', -7.1) }}"></div></div>
                <label>Latitude<input id="complaint-latitude" name="latitude" type="number" step="any" value="{{ old('latitude') }}"></label><label>Longitude<input id="complaint-longitude" name="longitude" type="number" step="any" value="{{ old('longitude') }}"></label>
            </div>
            @foreach ($errors->all() as $error)<small class="error">{{ $error }}</small>@endforeach
            <button class="btn btn-primary">Envoyer mon signalement →</button>
        </form>
    </section>
@endsection
@push('scripts')<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="{{ asset('js/location-picker.js') }}"></script>@endpush

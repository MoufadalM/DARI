@extends('layouts.app')
@section('title', isset($property) ? 'Modifier l’annonce — DARI' : 'Publier une annonce — DARI')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
    @php($selectedRegion = $regions->firstWhere('id', (int) old('region_id', $property->region_id ?? 0)))
    <section class="form-page"><span class="eyebrow">ESPACE VENDEUR</span><h1>{{ isset($property) ? 'Modifier votre' : 'Publier un' }} <em>bien.</em></h1><p>Les champs marqués d’un * sont obligatoires.</p>
        <form class="form-card" method="post" enctype="multipart/form-data" action="{{ isset($property) ? route('properties.update', $property) : route('properties.store') }}" data-city-endpoint="{{ url('/regions') }}">
            @csrf @if (isset($property)) @method('PUT') @endif
            <div class="form-grid">
                <label>Titre de l’annonce *<input name="title" required value="{{ old('title', $property->title ?? '') }}"></label>
                <x-select name="type" label="Type de bien" placeholder="Choisir un type" :options="['house' => 'Maison', 'apartment' => 'Appartement', 'villa' => 'Villa', 'studio' => 'Studio', 'land' => 'Terrain']" :value="old('type', $property->type ?? '')" :required="true" />
                <x-select name="transaction" label="Transaction" placeholder="Choisir une transaction" :options="['sale' => 'Vente', 'rent' => 'Location']" :value="old('transaction', $property->transaction ?? '')" :required="true" />
                <x-select name="region_id" label="Région" placeholder="Sélectionner une région" :options="$regions->pluck('name', 'id')" :value="old('region_id', $property->region_id ?? '')" native-class="region-select" :required="true" :searchable="true" />
                <x-select name="city_id" label="Ville" placeholder="Choisir d’abord une région" loaded-placeholder="Sélectionner une ville" :options="$selectedRegion?->cities?->pluck('name', 'id') ?? []" :value="old('city_id', $property->city_id ?? '')" native-class="city-select" :required="true" :disabled="!old('region_id', $property->region_id ?? null)" :searchable="true" empty-message="Aucune ville pour cette région" />
                <label>Adresse complète *<input name="address" required value="{{ old('address', $property->address ?? '') }}"></label>
                <label>Prix (DH) *<input name="price" type="number" min="0" step="0.01" required value="{{ old('price', $property->price ?? '') }}"></label>
                <label>Surface (m²) *<input name="area" type="number" min="1" required value="{{ old('area', $property->area ?? '') }}"></label>
                <label>Chambres<input name="bedrooms" type="number" min="0" value="{{ old('bedrooms', $property->bedrooms ?? '') }}"></label>
                <label>Salles de bain<input name="bathrooms" type="number" min="0" value="{{ old('bathrooms', $property->bathrooms ?? '') }}"></label>
                @if (isset($property))<x-select name="status" label="Statut" placeholder="Choisir un statut" :options="['available' => 'Disponible', 'rented' => 'Loué', 'sold' => 'Vendu']" :value="old('status', $property->status)" :required="true" />@endif
                <label class="wide">Description *<textarea name="description" rows="5" required>{{ old('description', $property->description ?? '') }}</textarea></label>
                <label class="wide">Photos (JPG, PNG, WebP — jusqu’à 10 photos, 8 Mo chacune)<input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple></label>
                @if (isset($property) && $property->images->isNotEmpty())<div class="wide current-images"><b>Photos actuelles — cochez celles à retirer</b><div class="image-manager">@foreach ($property->images as $image)<label class="image-choice"><img src="{{ Storage::url($image->path) }}" alt="Photo du bien"><span><input type="checkbox" name="delete_images[]" value="{{ $image->id }}"> Supprimer</span></label>@endforeach</div></div>@endif
                <div class="wide"><label>Localisation du bien — cliquez sur la carte pour placer le repère</label><div id="property-picker" class="location-picker" data-lat-input="property-latitude" data-lng-input="property-longitude" data-lat="{{ old('latitude', $property->latitude ?? 31.8) }}" data-lng="{{ old('longitude', $property->longitude ?? -7.1) }}"></div></div>
                <label>Latitude<input id="property-latitude" name="latitude" type="number" step="any" value="{{ old('latitude', $property->latitude ?? '') }}"></label><label>Longitude<input id="property-longitude" name="longitude" type="number" step="any" value="{{ old('longitude', $property->longitude ?? '') }}"></label>
            </div>
            @foreach ($errors->all() as $error)<small class="error">{{ $error }}</small>@endforeach
            <button class="btn btn-primary">{{ isset($property) ? 'Enregistrer les modifications' : 'Publier l’annonce' }} →</button>
        </form>
    </section>
@endsection
@push('scripts')<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="{{ asset('js/location-picker.js') }}"></script>@endpush

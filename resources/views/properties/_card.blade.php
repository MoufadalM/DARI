@php
    $photo = $property->images->first()?->path ?? $property->image;
    $isFavorite = auth()->check()
        && auth()->user()->favoriteProperties()->where('properties.id', $property->getKey())->exists();
@endphp
<article class="property-card">
    <a class="property-card-link" href="{{ route('properties.show', $property) }}">
        <div class="property-image" @if($photo) style="background-image:url('{{ Storage::url($photo) }}')" @endif>
            <span class="status-pill">À {{ $property->transaction === 'rent' ? 'louer' : 'vendre' }}</span>
        </div>
        <div class="property-info">
            <span>{{ $property->cityRecord?->name ?? $property->city }} · {{ $property->regionRecord?->name ?? $property->region }} · {{ ['apartment' => 'Appartement', 'house' => 'Maison', 'villa' => 'Villa', 'studio' => 'Studio', 'land' => 'Terrain'][$property->type] ?? ucfirst($property->type) }}</span>
            <h3>{{ $property->title }}</h3>
            <strong>{{ number_format($property->price, 0, ',', ' ') }} <small>DH{{ $property->transaction === 'rent' ? ' / mois' : '' }}</small></strong>
            <div class="property-meta">{{ $property->area }} m² {{ $property->bedrooms !== null ? '· '.$property->bedrooms.' ch.' : '' }}</div>
        </div>
    </a>
    @auth
        <form class="favorite-toggle-form" method="post" action="{{ route('favorites.toggle', $property) }}">
            @csrf
            <button class="favorite-toggle {{ $isFavorite ? 'is-favorite' : '' }}" type="submit" aria-label="{{ $isFavorite ? 'Retirer des coups de cœur' : 'Ajouter aux coups de cœur' }}" aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
                <svg class="heart-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
            </button>
        </form>
    @else
        <a class="favorite-toggle-form favorite-toggle" href="{{ route('login') }}" aria-label="Connectez-vous pour ajouter aux coups de cœur">
            <svg class="heart-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
        </a>
    @endauth
</article>

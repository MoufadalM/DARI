@extends('layouts.app')

@section('title', $property->title.' — Khadamati')

@section('content')
@php
    $photos = $property->images->isNotEmpty() ? $property->images : collect();
    $seller = $property->user;
    $sellerPhone = $seller->phone;
    $formattedPhone = $sellerPhone
        ? preg_replace('/^\+212(\d)(\d{2})(\d{2})(\d{2})(\d{2})$/', '+212 $1 $2 $3 $4 $5', $sellerPhone)
        : null;
@endphp

<section class="detail">
    <a class="back-link" href="{{ url()->previous() }}">← Retour aux annonces</a>
    <div class="detail-gallery">
        @forelse($photos as $photo)
            <img src="{{ Storage::url($photo->path) }}" alt="Photo de {{ $property->title }}">
        @empty
            @if($property->image)
                <img src="{{ Storage::url($property->image) }}" alt="Photo de {{ $property->title }}">
            @else
                <div class="property-image"></div>
            @endif
        @endforelse
    </div>

    <div class="detail-body">
        <div>
            <span class="eyebrow">{{ $property->cityRecord?->name ?? $property->city }} · {{ $property->regionRecord?->name ?? $property->region }} · {{ ['apartment' => 'Appartement', 'house' => 'Maison', 'villa' => 'Villa', 'studio' => 'Studio', 'land' => 'Terrain'][$property->type] ?? $property->type }}</span>
            <h1>{{ $property->title }}</h1>
            <p>{{ $property->address }}</p>
            <p>{{ $property->description }}</p>
            <p>{{ $property->area }} m² {{ $property->bedrooms !== null ? '· '.$property->bedrooms.' chambres' : '' }} {{ $property->bathrooms !== null ? '· '.$property->bathrooms.' salles de bain' : '' }}</p>
        </div>

        <aside class="price-box">
            <span>PRIX {{ $property->transaction === 'rent' ? 'MENSUEL' : 'DE VENTE' }}</span>
            <h2>{{ number_format($property->price, 0, ',', ' ') }} DH</h2>
            @if($property->transaction === 'rent')<small>par mois</small>@endif

            <div class="seller-contact">
                @if($seller->avatar_path)
                    <img class="seller-avatar" src="{{ Storage::url($seller->avatar_path) }}" alt="Photo de {{ $seller->name }}">
                @else
                    <span class="seller-avatar seller-avatar-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr($seller->name, 0, 1)) }}</span>
                @endif
                <div>
                    <small>VENDEUR</small>
                    <strong>{{ $seller->name }}</strong>
                </div>
            </div>

            <div class="seller-phone-row">
                @if($sellerPhone)
                    <a class="seller-phone" href="tel:{{ $sellerPhone }}">{{ $formattedPhone }}</a>
                    <button class="seller-copy-button" type="button" data-copy-phone="{{ $sellerPhone }}" aria-label="Copier le numéro" title="Copier le numéro">📋</button>
                @else
                    <p class="seller-phone-missing">Le vendeur n’a pas renseigné de numéro de téléphone.</p>
                @endif
                <span class="sr-only" data-copy-feedback aria-live="polite"></span>
                @auth
                    @if(auth()->id() === $seller->id)
                        <form class="seller-message-form" method="post" action="{{ route('messages.start', $property) }}">
                            @csrf
                            <button class="seller-message-button" type="submit" aria-label="Ouvrir la conversation de cette annonce" title="Ouvrir la conversation de cette annonce">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.3 10.8 7.4-4.5m-7.4 7.9 7.4 4.5"/></svg>
                            </button>
                        </form>
                    @elseif($property->status === 'available')
                        <form class="seller-message-form" method="post" action="{{ route('messages.start', $property) }}">
                            @csrf
                            <button class="seller-message-button" type="submit" aria-label="Envoyer un message au vendeur" title="Envoyer un message au vendeur">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.3 10.8 7.4-4.5m-7.4 7.9 7.4 4.5"/></svg>
                            </button>
                        </form>
                    @endif
                @elseif($property->status === 'available')
                    <a class="seller-message-button" href="{{ route('login') }}" aria-label="Connectez-vous pour envoyer un message" title="Connectez-vous pour envoyer un message">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.3 10.8 7.4-4.5m-7.4 7.9 7.4 4.5"/></svg>
                    </a>
                @endauth
            </div>

            @auth
                @if(auth()->id() === $seller->id)
                    <a class="btn btn-outline full" href="{{ route('properties.edit', $property) }}">Gérer mon annonce</a>
                @endif
            @else
                <a class="btn btn-primary full" href="{{ route('login') }}">Connectez-vous pour contacter</a>
            @endauth
        </aside>
    </div>
</section>
@endsection


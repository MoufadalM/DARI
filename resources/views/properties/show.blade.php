@extends('layouts.app')

@section('title', $property->title.' — DARI')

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

            @if($sellerPhone)
                <a class="seller-phone" href="tel:{{ $sellerPhone }}">{{ $formattedPhone }}</a>
                <button class="phone-copy" type="button" data-copy-phone="{{ $sellerPhone }}">Copier le numéro</button>
                <span class="sr-only" data-copy-feedback aria-live="polite"></span>
            @else
                <p class="seller-phone-missing">Le vendeur n’a pas renseigné de numéro de téléphone.</p>
            @endif

            @auth
                @if(auth()->id() !== $seller->id && $property->status === 'available')
                    <form method="post" action="{{ route('messages.start', $property) }}">
                        @csrf
                        <button class="btn btn-primary full" type="submit">Contacter le vendeur <span>→</span></button>
                    </form>
                @elseif(auth()->id() === $seller->id)
                    <a class="btn btn-outline full" href="{{ route('properties.edit', $property) }}">Gérer mon annonce</a>
                @endif
            @else
                <a class="btn btn-primary full" href="{{ route('login') }}">Connectez-vous pour contacter</a>
            @endauth
        </aside>
    </div>
</section>
@endsection


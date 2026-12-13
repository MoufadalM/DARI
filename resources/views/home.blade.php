@extends('layouts.app')

@section('title', 'Accueil — Khadamati')

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset('images/hero-villa.jpg') }}')">
        <div class="hero-copy">
            <h1>Trouvez votre futur<br>chez-vous avec <em>Khadamati</em></h1>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('properties.index', ['transaction' => 'sale']) }}">⌕ &nbsp; Acheter un bien</a>
                <a class="btn btn-outline" href="{{ route('register', ['role' => 'seller']) }}">＋ &nbsp; Publier une annonce</a>
                <a class="btn btn-text" href="{{ route('complaints.create') }}">Signaler un problème <span>↗</span></a>
            </div>
            <div class="hero-proof">
                <div class="avatar-stack"><b>Y</b><b>M</b><b>A</b></div>
                <span><strong>Une communauté qui avance.</strong><br>Le bon endroit commence ici.</span>
            </div>
        </div>
    </section>

    <section class="search-panel">
        <div>
            <small>JE CHERCHE À</small>
            <x-select id="search-transaction" name="search_transaction" label="Acheter ou louer" label-class="sr-only" placeholder="Choisir une transaction" :options="['sale' => 'Acheter', 'rent' => 'Louer']" value="sale" :searchable="false" wrapper-class="compact-select" />
        </div>
        <div>
            <small>QUEL TYPE DE BIEN ?</small>
            <x-select id="search-type" name="search_type" label="Type de bien" label-class="sr-only" placeholder="Tous les biens" :options="['apartment' => 'Appartement', 'house' => 'Maison', 'land' => 'Terrain']" :searchable="false" wrapper-class="compact-select" />
        </div>
        <div><small>OÙ ?</small><input id="search-city" placeholder="Ville, région…"></div>
        <a class="btn btn-primary" href="{{ route('properties.index') }}" id="search-submit">Voir les annonces <span>→</span></a>
    </section>

    <section class="section services">
        <div class="section-heading">
            <h2>Tout commence <em>chez vous.</em></h2>
        </div>
        <div class="service-grid">
            <a href="{{ route('properties.index', ['transaction' => 'sale']) }}" class="service-card">
                <span class="service-icon blue">⌂</span><span class="service-number">01 / IMMOBILIER</span>
                <h3>Trouvez votre place</h3><p>Des annonces vérifiées pour acheter, louer ou vendre en toute confiance.</p><span class="card-arrow">↗</span>
            </a>
            <a href="{{ route('map') }}" class="service-card">
                <span class="service-icon green">⌖</span><span class="service-number">02 / CARTE</span>
                <h3>Explorez autour de vous</h3><p>Découvrez les biens disponibles et leur quartier sur une carte interactive.</p><span class="card-arrow">↗</span>
            </a>
            <a href="{{ route('complaints.create') }}" class="service-card">
                <span class="service-icon sand">♧</span><span class="service-number">03 / CITOYENNETÉ</span>
                <h3>Faites bouger les choses</h3><p>Signalez les problèmes du quotidien. Une ville meilleure se construit ensemble.</p><span class="card-arrow">↗</span>
            </a>
        </div>
    </section>

    <section class="section listings">
        <div class="section-heading">
            <h2>Des lieux à <em>découvrir.</em></h2>
            <a class="link-arrow" href="{{ route('properties.index') }}">Toutes les annonces <span>→</span></a>
        </div>
        <div class="property-grid">
            @forelse($properties as $property)
                @include('properties._card', ['property' => $property])
            @empty
                <div class="empty-state">Les nouvelles adresses arrivent bientôt. <a href="{{ route('properties.index') }}">Explorer les annonces →</a></div>
            @endforelse
        </div>
    </section>

    <section class="community community-single">
        <div>
            <h2>Un quartier plus agréable,<br><em>ça se construit ensemble.</em></h2>
            <a href="{{ route('complaints.create') }}" class="btn btn-primary">Déposer une réclamation <span>→</span></a>
        </div>
    </section>

    <section class="how section">
        <div><h2>Votre projet, en<br><em>trois étapes.</em></h2></div>
        <div class="steps">
            <article><b>01</b><h3>Explorez</h3><p>Filtrez les annonces par ville, budget et type de bien.</p></article>
            <article><b>02</b><h3>Connectez-vous</h3><p>Créez votre espace pour contacter les vendeurs ou publier votre annonce.</p></article>
            <article><b>03</b><h3>Faites comme chez vous</h3><p>Avancez dans votre projet et participez à la vie de votre quartier.</p></article>
        </div>
    </section>
@endsection

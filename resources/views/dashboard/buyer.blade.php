@extends('layouts.app')

@section('title', 'Mon espace — DARI')

@section('content')
@php($unreadMessages = auth()->user()->unreadMessagesCount())
<section class="dash-head">
    <span class="eyebrow">VOTRE ESPACE DARI</span>
    <h1>Bonjour {{ Str::before(auth()->user()->name, ' ') }}<em>.</em></h1>
    <p>Qu’est-ce qui vous amène aujourd’hui ?</p>
</section>
<a class="dashboard-message-alert" data-dashboard-alert href="{{ route('messages.index') }}" @if($unreadMessages === 0) hidden @endif>
    <span aria-hidden="true">✉</span> Vous avez <strong data-dashboard-unread-number>{{ $unreadMessages }}</strong> message{{ $unreadMessages === 1 ? '' : 's' }} non lu{{ $unreadMessages === 1 ? '' : 's' }} <b>Voir les messages →</b>
</a>
<section class="buyer-grid">
    <a href="{{ route('search.purchase') }}" class="buyer-card"><span class="service-icon blue">⌂</span><span class="service-number">01 / IMAGINER</span><h2>ACHAT</h2><p>Le prochain chapitre de votre histoire commence ici.</p><span class="card-arrow">↗</span></a>
    <a href="{{ route('seller.start') }}" class="buyer-card"><span class="service-icon sand">↗</span><span class="service-number">02 / PARTAGER</span><h2>VENTE</h2><p>Donnez à votre bien l’attention qu’il mérite.</p><span class="card-arrow">↗</span></a>
    <a href="{{ route('search.land') }}" class="buyer-card"><span class="service-icon green">▧</span><span class="service-number">03 / IMAGINER</span><h2>LOT</h2><p>Trouvez le terrain où vos idées prendront forme.</p><span class="card-arrow">↗</span></a>
    <a href="{{ route('complaints.create') }}" class="buyer-card"><span class="service-icon pink">♧</span><span class="service-number">04 / AGIR</span><h2>RÉCLAMATION</h2><p>Un quartier meilleur se construit ensemble.</p><span class="card-arrow">↗</span></a>
</section>
<a class="map-round" href="{{ route('map') }}"><span>⌖</span></a>
<p class="map-label">EXPLORER SUR LA CARTE</p>
@endsection

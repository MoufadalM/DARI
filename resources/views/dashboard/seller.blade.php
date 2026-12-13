@extends('layouts.app')

@section('title', 'Espace vendeur — DARI')

@section('content')
@php($unreadMessages = auth()->user()->unreadMessagesCount())
<section class="dash-head">
    <span class="eyebrow">ESPACE VENDEUR</span>
    <h1>Bonjour {{ Str::before(auth()->user()->name, ' ') }}<em>.</em></h1>
    <p>Votre activité, simplement.</p>
    <a class="btn btn-primary" href="{{ route('properties.create') }}">＋ Publier un bien</a>
</section>
<a class="dashboard-message-alert" data-dashboard-alert href="{{ route('messages.index') }}" @if($unreadMessages === 0) hidden @endif>
    <span aria-hidden="true">✉</span> Vous avez <strong data-dashboard-unread-number>{{ $unreadMessages }}</strong> message{{ $unreadMessages === 1 ? '' : 's' }} non lu{{ $unreadMessages === 1 ? '' : 's' }} <b>Voir les messages →</b>
</a>
<section class="seller-grid">
    <a class="seller-panel" href="{{ route('properties.mine') }}"><span class="service-icon blue">▤</span><h2>Mes annonces</h2><p>Consultez toutes vos annonces immobilières.</p><span class="card-arrow">↗</span></a>
    <a class="seller-panel" href="{{ route('properties.create') }}"><span class="service-icon green">＋</span><h2>Ajouter un bien</h2><p>Publiez une maison, un appartement ou un terrain.</p><span class="card-arrow">↗</span></a>
    <a class="seller-panel" href="{{ route('complaints.index') }}"><span class="service-icon sand">♧</span><h2>Mes réclamations</h2><p>Suivez vos signalements de quartier.</p><span class="card-arrow">↗</span></a>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Annonces immobilières — DARI')
@section('content')
    <section class="page-intro"><span class="eyebrow">LE BON ENDROIT VOUS ATTEND</span><h1>Explorez les <em>annonces.</em></h1><p>Des lieux à vivre, partout au Maroc.</p></section>
    <form class="filter-bar" method="get">
        <x-select name="transaction" label="Transaction" label-class="sr-only" placeholder="Acheter ou louer" :options="['sale' => 'À vendre', 'rent' => 'À louer']" :value="request('transaction')" />
        <x-select name="type" label="Type de bien" label-class="sr-only" placeholder="Tous les biens" :options="['apartment' => 'Appartement', 'house' => 'Maison', 'villa' => 'Villa', 'studio' => 'Studio', 'land' => 'Terrain']" :value="request('type')" />
        <input name="city" aria-label="Ville" placeholder="Ville" value="{{ request('city') }}">
        <input name="max_price" aria-label="Budget maximum en dirhams" type="number" placeholder="Budget max (DH)" value="{{ request('max_price') }}">
        <button class="btn btn-primary">Filtrer <span>→</span></button>
    </form>
    @include('properties._results')
@endsection

@extends('layouts.app')

@section('title', 'Mes coups de cœur — Khadamati')

@section('content')
<section class="page-intro">
    <h1>Mes coups de <em>cœur.</em></h1>
</section>
@if($properties->count() > 0)
    @include('properties._results')
@else
    <section class="favorites-empty">
        <svg class="heart-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/></svg>
        <h2>Vos coups de cœur vous attendent.</h2>
        <p>Parcourez les annonces et appuyez sur le cœur pour les garder ici.</p>
        <a class="btn btn-primary" href="{{ route('properties.index') }}">Explorer les annonces <span>→</span></a>
    </section>
@endif
@endsection

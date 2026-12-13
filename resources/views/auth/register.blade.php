@extends('layouts.app')

@section('title', 'Créer mon compte — DARI')

@section('content')
<section class="auth-wrap">
    <div class="auth-side">
        <span class="eyebrow">BIENVENUE CHEZ VOUS</span>
        <h1>Un nouveau<br>départ <em>commence ici.</em></h1>
        <p>Un compte pour trouver votre prochain chez-vous ou partager votre bien avec le Maroc.</p>
        <div class="auth-quote">« La maison, c’est le point de départ de tout. »</div>
    </div>

    <div class="auth-card">
        <span class="eyebrow">CRÉER UN COMPTE</span>
        <h2>Rejoignez DARI</h2>
        <div class="role-choice">
            <a class="{{ $role === 'buyer' ? 'selected' : '' }}" href="{{ route('register', ['role' => 'buyer']) }}">⌂ <span><b>Acheteur</b><small>Je cherche un bien</small></span></a>
            <a class="{{ $role === 'seller' ? 'selected' : '' }}" href="{{ route('register', ['role' => 'seller']) }}">↗ <span><b>Vendeur</b><small>Je publie un bien</small></span></a>
        </div>

        <form method="post" action="{{ route('register.store') }}">
            @csrf
            <input type="hidden" name="role" value="{{ in_array($role, ['buyer', 'seller'], true) ? $role : 'buyer' }}">
            <label>Nom complet
                <input name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Ex. Salma El Amrani">
            </label>
            @error('name')<small class="error">{{ $message }}</small>@enderror

            <label>Adresse email
                <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="vous@exemple.ma">
            </label>
            @error('email')<small class="error">{{ $message }}</small>@enderror

            <label>Numéro de téléphone marocain
                <input name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel" minlength="10" maxlength="20" pattern="(?:\+212\s*|0)[5-7][0-9\s().-]{8,16}" placeholder="+212 6 12 34 56 78 ou 06 12 34 56 78">
            </label>
            <small class="field-hint">Utilisé pour les contacts liés à vos annonces. Ex. +212 6 12 34 56 78.</small>
            @error('phone')<small class="error">{{ $message }}</small>@enderror

            <label>Mot de passe
                <input name="password" type="password" required autocomplete="new-password" placeholder="8 caractères minimum">
            </label>
            @error('password')<small class="error">{{ $message }}</small>@enderror

            <label>Confirmer le mot de passe
                <input name="password_confirmation" type="password" required autocomplete="new-password">
            </label>

            <button class="btn btn-primary full" type="submit">Créer mon compte <span>→</span></button>
        </form>
        <p class="auth-foot">Déjà inscrit·e ? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Connexion — Khadamati')
@section('content')
<section class="auth-wrap">
    <div class="auth-side"><span class="eyebrow">HEUREUX DE VOUS REVOIR</span><h1>Votre espace,<br>votre <em>prochain projet.</em></h1><p>Retrouvez vos annonces, vos démarches et vos coups de cœur.</p></div>
    <div class="auth-card">
        <span class="eyebrow">CONNEXION</span><h2>Ravi de vous revoir.</h2>
        @if(session('status'))<div class="notice">{{ session('status') }}</div>@endif
        @error('google')<div class="notice google-notice">{{ $message }}</div>@enderror
        <a class="google-signin-button" href="{{ route('login.google') }}"><span class="google-mark" aria-hidden="true">G</span>Se connecter avec Google</a>
        @unless(config('services.google.client_id') && config('services.google.client_secret'))
            <small class="field-hint google-setup-hint">Google nécessite la configuration OAuth du site.</small>
        @endunless
        <div class="auth-divider"><span>ou avec votre adresse email</span></div>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <label>Adresse email<input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"></label>
            @error('email')<small class="error">{{ $message }}</small>@enderror
            <label>Mot de passe<input name="password" type="password" required autocomplete="current-password"></label>
            @error('password')<small class="error">{{ $message }}</small>@enderror
            <label class="check"><input type="checkbox" name="remember"> Se souvenir de moi</label>
            <button class="btn btn-primary full">Se connecter <span>→</span></button>
        </form>
        <p class="auth-foot"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
        <p class="auth-foot">Nouveau sur Khadamati ? <a href="{{ route('register') }}">Créer un compte</a></p>
    </div>
</section>
@endsection

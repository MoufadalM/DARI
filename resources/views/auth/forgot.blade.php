@extends('layouts.app')

@section('title', 'Mot de passe oublié — Khadamati')

@section('content')
    <section class="auth-wrap">
        <div class="auth-side">
            <span class="eyebrow">RÉCUPÉRATION DU COMPTE</span>
            <h1>On retrouve<br>le <em>chemin ensemble.</em></h1>
            <p>Entrez votre adresse email. Nous vous enverrons un lien sécurisé pour choisir un nouveau mot de passe.</p>
        </div>
        <div class="auth-card">
            <h2>Mot de passe oublié ?</h2>
            @if(session('status'))<div class="notice">{{ session('status') }}</div>@endif
            <form method="post" action="{{ route('password.email') }}">
                @csrf
                <label>Adresse email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"></label>
                @error('email')<small class="error">{{ $message }}</small>@enderror
                <button class="btn btn-primary full">Envoyer le lien <span>→</span></button>
            </form>
            <p class="auth-foot"><a href="{{ route('login') }}">Retour à la connexion</a></p>
        </div>
    </section>
@endsection

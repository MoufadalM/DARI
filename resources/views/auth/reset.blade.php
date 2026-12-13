@extends('layouts.app')

@section('title', 'Nouveau mot de passe — Khadamati')

@section('content')
    <section class="auth-wrap">
        <div class="auth-side">
            <span class="eyebrow">NOUVEAU MOT DE PASSE</span>
            <h1>Un mot de passe<br>tout <em>neuf.</em></h1>
            <p>Choisissez un nouveau mot de passe pour retrouver l’accès à votre compte.</p>
        </div>
        <div class="auth-card">
            <h2>Réinitialiser</h2>
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <label>Adresse email<input name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"></label>
                <label>Nouveau mot de passe<input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
                @error('password')<small class="error">{{ $message }}</small>@enderror
                <label>Confirmer le mot de passe<input name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></label>
                @error('email')<small class="error">{{ $message }}</small>@enderror
                <button class="btn btn-primary full">Enregistrer le nouveau mot de passe</button>
            </form>
        </div>
    </section>
@endsection

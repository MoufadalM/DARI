@extends('layouts.app')

@section('title', 'Mon profil — Khadamati')

@section('content')
<section class="profile-page">
    <span class="eyebrow">VOS INFORMATIONS</span>
    <h1>Paramètres du profil</h1>
    <p>Vos coordonnées sont utilisées sur vos annonces et dans vos conversations Khadamati.</p>

    <form class="profile-card" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="profile-avatar-preview">
            @if($user->avatar_path)
                <img src="{{ Storage::url($user->avatar_path) }}" alt="Photo de profil de {{ $user->name }}">
            @else
                <span aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            @endif
        </div>

        <label>Nom complet
            <input type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
        </label>
        @error('name')<small class="error">{{ $message }}</small>@enderror

        <label>Numéro de téléphone marocain
            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" inputmode="tel" minlength="10" maxlength="20" pattern="(?:\+212\s*|0)[5-7][0-9\s().-]{8,16}" placeholder="+212 6 12 34 56 78 ou 06 12 34 56 78" required>
        </label>
        <small class="field-hint">Formats acceptés : +212 6/7… ou 06/07… (espaces et tirets facultatifs).</small>
        @error('phone')<small class="error">{{ $message }}</small>@enderror

        <label>Photo de profil <span class="field-hint">(JPG, PNG ou WebP · 2 Mo maximum)</span>
            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
        </label>
        @error('avatar')<small class="error">{{ $message }}</small>@enderror

        <div class="profile-actions">
            <button class="btn btn-primary" type="submit">Enregistrer les changements</button>
            <a class="btn btn-outline" href="{{ route('dashboard') }}">Retour à mon espace</a>
        </div>
    </form>
</section>
@endsection

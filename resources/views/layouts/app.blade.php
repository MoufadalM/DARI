<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Khadamati — Habiter autrement')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/khadamati-logo.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dari.css') }}">
    <link rel="stylesheet" href="{{ asset('css/selects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/communication.css') }}">
    @stack('head')
</head>
<body>
    <header class="nav">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/khadamati-logo.jpeg') }}" alt=""><span>khadamati</span></a>
        <button class="menu-toggle" aria-label="Menu">☰</button>
        @auth
            @php($unreadMessages = auth()->user()->unreadMessagesCount())
            @php($favoritesCount = auth()->user()->favoriteProperties()->where('status', 'available')->count())
        @endauth
        <nav class="nav-links">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('about') }}">À propos</a>
            <a href="{{ route('properties.index') }}">Toutes les annonces</a>
            @auth
                <a href="{{ route('complaints.index') }}">Réclamations</a>
                <a class="nav-messages" href="{{ route('messages.index') }}" aria-label="Messages{{ $unreadMessages ? ', '.$unreadMessages.' non lus' : '' }}">
                    Messages
                    @if($unreadMessages > 0)<span class="nav-message-count" data-unread-count data-count-url="{{ route('messages.unread-count') }}">{{ $unreadMessages }}</span>@else<span class="nav-message-count" data-unread-count data-count-url="{{ route('messages.unread-count') }}" hidden>0</span>@endif
                </a>
            @endauth
        </nav>
        <div class="nav-actions">
            @auth
                <details class="nav-profile-menu">
                    <summary class="nav-profile-trigger" aria-label="Ouvrir le menu du profil" title="Profil">
                        @if(auth()->user()->avatar_path)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->avatar_path) }}" alt="">
                        @else
                            <span aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                    </summary>
                    <div class="nav-profile-dropdown">
                        <a class="nav-profile-greeting" href="{{ route('dashboard') }}">Bonjour, {{ Str::before(auth()->user()->name, ' ') }}</a>
                        <a href="{{ route('profile.edit') }}">Profil</a>
                        <form class="nav-profile-logout" method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="nav-profile-logout-button" type="submit">Déconnexion</button>
                        </form>
                    </div>
                </details>
                <a class="nav-favorites-cart" href="{{ route('favorites.index') }}" aria-label="Mes coups de cœur, {{ $favoritesCount }} annonce{{ $favoritesCount === 1 ? '' : 's' }}" title="Mes coups de cœur">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.3 10.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="10" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg>
                    @if($favoritesCount > 0)<span class="nav-favorites-count" aria-hidden="true">{{ $favoritesCount }}</span>@endif
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-small nav-login">Connexion</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
        @yield('content')
    </main>

    <footer class="footer">
        <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/khadamati-logo.jpeg') }}" alt=""><span>khadamati</span></a>
        <p>Le Maroc, chez vous. Immobilier et citoyenneté réunis.</p>
        <span>© {{ date('Y') }} khadamati</span>
    </footer>
    @if(request()->routeIs('properties.index'))
        <a class="map-fab" href="{{ route('map') }}" aria-label="Explorer la carte" title="Explorer la carte">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/><circle cx="12" cy="9" r="2.3"/></svg>
        </a>
    @endif
    <script src="{{ asset('js/dari.js') }}"></script>
    <script src="{{ asset('js/selects.js') }}"></script>
    <script src="{{ asset('js/messages.js') }}"></script>
    <script src="{{ asset('js/phone-copy.js') }}"></script>
    @stack('scripts')
</body>
</html>

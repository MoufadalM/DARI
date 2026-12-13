<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DARI — Habiter autrement')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dari.css') }}">
    <link rel="stylesheet" href="{{ asset('css/selects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/communication.css') }}">
    @stack('head')
</head>
<body>
    <header class="nav">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">D</span>DARI<span class="brand-dot">.</span></a>
        <button class="menu-toggle" aria-label="Menu">☰</button>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('search.purchase') }}">Acheter</a>
            <a href="{{ route('search.rent') }}">Louer</a>
            <a href="{{ auth()->check() && auth()->user()->role === 'seller' ? route('properties.create') : (auth()->check() ? route('seller.start') : route('register', ['role' => 'seller'])) }}">Vendre</a>
            <a href="{{ route('search.land') }}">Terrains</a>
            <a href="{{ route('complaints.create') }}">Réclamations</a>
            <a href="{{ route('about') }}">À propos</a>
        </nav>
        <div class="nav-actions">
            @auth
                @php($unreadMessages = auth()->user()->unreadMessagesCount())
                <a class="nav-user" href="{{ route('dashboard') }}">Bonjour, {{ Str::before(auth()->user()->name, ' ') }}</a>
                <a class="nav-messages" href="{{ route('messages.index') }}" aria-label="Messages{{ $unreadMessages ? ', '.$unreadMessages.' non lus' : '' }}">
                    Messages
                    @if($unreadMessages > 0)<span class="nav-message-count" data-unread-count data-count-url="{{ route('messages.unread-count') }}">{{ $unreadMessages }}</span>@else<span class="nav-message-count" data-unread-count data-count-url="{{ route('messages.unread-count') }}" hidden>0</span>@endif
                </a>
                <a class="nav-profile" href="{{ route('profile.edit') }}">Profil</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-quiet" type="submit">Déconnexion</button></form>
            @else
                <a href="{{ route('login') }}" class="nav-login">Connexion</a>
                <a class="btn btn-primary btn-small" href="{{ route('register') }}">Créer un compte</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
        @yield('content')
    </main>

    <footer class="footer">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">D</span>DARI<span class="brand-dot">.</span></a>
        <p>Le Maroc, chez vous. Immobilier et citoyenneté réunis.</p>
        <span>© {{ date('Y') }} DARI</span>
    </footer>
    <script src="{{ asset('js/dari.js') }}"></script>
    <script src="{{ asset('js/selects.js') }}"></script>
    <script src="{{ asset('js/messages.js') }}"></script>
    <script src="{{ asset('js/phone-copy.js') }}"></script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CareerPath AI</title>

    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/inter-latin-600-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body_class')">

    <header class="navbar">
        <a href="/" class="logo">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="30" height="30">
            <span class="nom-site">CareerPath AI</span>
        </a>

        <nav>
            <a href="/" class="{{ request()->is('/') ? 'actif' : '' }}">Accueil</a>

            @guest
                <a href="/connexion" class="{{ request()->is('connexion') ? 'actif' : '' }}">Connexion</a>
                <a href="/inscription" class="btn">Commencer</a>
            @endguest

            @auth
                <a href="/cv/nouveau" class="{{ request()->is('cv*') ? 'actif' : '' }}">Nouvelle analyse</a>
                <a href="/profil" class="{{ request()->is('profil') ? 'actif' : '' }}">Mon profil</a>
                @if (auth()->user()->role === 'admin')
                    <a href="/admin/dashboard" class="{{ request()->is('admin*') ? 'actif' : '' }}">Admin</a>
                @endif
                <a href="/profil" class="utilisateur">
                    <span class="avatar-mini">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="/deconnexion">
                    @csrf
                    <button type="submit" class="btn btn-clair">Déconnexion</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>CareerPath AI — 2026</p>
    </footer>

    <nav class="dock" aria-label="Menu mobile">
        <a href="/" class="{{ request()->is('/') ? 'actif' : '' }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11 12 3l9 8v10h-6v-6H9v6H3z"/></svg>
            <span>Accueil</span>
        </a>
        @guest
            <a href="/connexion" class="{{ request()->is('connexion') ? 'actif' : '' }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                <span>Connexion</span>
            </a>
            <a href="/inscription" class="{{ request()->is('inscription') ? 'actif' : '' }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                <span>Inscription</span>
            </a>
        @endguest
        @auth
            <a href="/cv/nouveau" class="{{ request()->is('cv*') ? 'actif' : '' }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                <span>Analyse</span>
            </a>
            <a href="/profil" class="{{ request()->is('profil') ? 'actif' : '' }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                <span>Profil</span>
            </a>
            @if (auth()->user()->role === 'admin')
                <a href="/admin/dashboard" class="{{ request()->is('admin*') ? 'actif' : '' }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
                    <span>Admin</span>
                </a>
            @endif
        @endauth
    </nav>

    <script src="{{ asset('js/animations.js') }}"></script>
</body>
</html>

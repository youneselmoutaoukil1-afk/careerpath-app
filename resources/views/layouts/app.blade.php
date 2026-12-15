<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CareerPath AI</title>

    {{-- Logo dans l'onglet du navigateur --}}
    <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">

    {{-- Polices (Google Fonts) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">
        <a href="/" class="logo">
            <img src="{{ asset('images/logo.svg') }}" alt="" width="34" height="34">
            CareerPath <span>AI</span>
        </a>

        <nav>
            <a href="/">Accueil</a>

            @guest
                <a href="/connexion">Connexion</a>
                <a href="/inscription" class="btn">Inscription</a>
            @endguest

            @auth
                <a href="/cv/nouveau">Nouvelle analyse</a>
                <a href="/profil">Mon profil</a>
                @if (auth()->user()->role === 'admin')
                    <a href="/admin/dashboard">Admin</a>
                @endif
                <span>Bonjour, {{ auth()->user()->name }}</span>
                <form method="POST" action="/deconnexion">
                    @csrf
                    <button type="submit" class="btn btn-clair">Déconnexion</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="container">
        {{-- Message de succès (ex : "Compte créé") --}}
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <img src="{{ asset('images/logo.svg') }}" alt="" width="24" height="24">
        <p>CareerPath AI — 2026</p>
    </footer>

</body>
</html>

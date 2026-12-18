@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="auth">
    <div class="card auth-carte">
        <div class="auth-avatar">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
        </div>

        <h1>Connexion</h1>
        <p class="gris">Content de te revoir.</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $erreur)
                    <p>{{ $erreur }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/connexion">
            @csrf

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required>
            </div>

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <input type="password" id="password" name="password" placeholder="Mot de passe" aria-label="Mot de passe" required>
            </div>

            <button type="submit" class="btn btn-grand">Se connecter</button>
        </form>
    </div>

    <p class="bas">Pas de compte ? <a href="/inscription">Créer un compte</a></p>
</div>
@endsection

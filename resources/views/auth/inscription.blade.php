@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="auth">
    <div class="card auth-carte">
        <div class="auth-avatar">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10" cy="8" r="4"/><path d="M2 21c0-4 4-6 8-6s8 2 8 6M19 8v6M16 11h6"/></svg>
        </div>

        <h1>Créer un compte</h1>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $erreur)
                    <p>{{ $erreur }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/inscription">
            @csrf

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nom complet" aria-label="Nom complet" required>
            </div>

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required>
            </div>

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <input type="password" id="password" name="password" placeholder="Mot de passe (8 caractères min.)" aria-label="Mot de passe" required>
            </div>

            <div class="champ">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmer le mot de passe" aria-label="Confirmer le mot de passe" required>
            </div>

            <button type="submit" class="btn btn-grand">S'inscrire</button>
        </form>
    </div>

    <p class="bas">Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
</div>
@endsection

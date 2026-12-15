@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="card" style="max-width: 450px; margin: auto;">
    <h2>Créer un compte</h2>

    {{-- Erreurs de validation --}}
    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/inscription">
        @csrf

        <label>Nom complet</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Mot de passe (8 caractères minimum)</label>
        <input type="password" name="password" required>

        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" required>

        <br><br>
        <button type="submit" class="btn">S'inscrire</button>
    </form>

    <p>Déjà inscrit ? <a href="/connexion">Se connecter</a></p>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="card" style="max-width: 450px; margin: auto;">
    <h2>Connexion</h2>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/connexion">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <br><br>
        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p>Pas de compte ? <a href="/inscription">Créer un compte</a></p>
</div>
@endsection

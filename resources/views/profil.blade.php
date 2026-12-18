@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
    <div class="card profil-entete">
        <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
        </div>
        <a href="/cv/nouveau" class="btn">Nouvelle analyse</a>
    </div>

    <div class="grille-3 stats bloc">
        <div class="card">
            <div class="chiffre">{{ $cvs->count() }}</div>
            <p>CV analysés</p>
        </div>
        <div class="card">
            <div class="chiffre">{{ $tests->where('statut', 'termine')->count() }}</div>
            <p>Tests terminés</p>
        </div>
        <div class="card">
            <div class="chiffre">{{ $tests->max('score_global') ?? '-' }}<span class="petit">/100</span></div>
            <p>Meilleur score global</p>
        </div>
    </div>

    <div class="card">
        <h3>Mes CV</h3>
        @forelse ($cvs as $cv)
            <div class="ligne">
                <span>{{ $cv->poste->titre }}</span>
                <div class="jauge mini-jauge"><i style="width: {{ $cv->score_cv }}%"></i></div>
                <span class="badge">{{ $cv->score_cv }}/100</span>
                <a href="/cv/{{ $cv->id }}">Voir l'analyse</a>
            </div>
        @empty
            <p class="gris">Aucun CV pour le moment.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Mes tests</h3>
        @forelse ($tests as $test)
            <div class="ligne">
                <span>{{ $test->training ? 'Entraînement' : 'Test' }} — {{ $test->poste->titre }}</span>
                <span class="badge">{{ $test->note ?? '-' }}/20</span>
                <span class="badge badge-clair">global {{ $test->score_global ?? '-' }}/100</span>
                <a href="/tests/{{ $test->id }}">Voir</a>
            </div>
        @empty
            <p class="gris">Aucun test pour le moment.</p>
        @endforelse
    </div>
@endsection

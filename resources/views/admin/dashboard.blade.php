@extends('layouts.app')

@section('title', 'Administration')

@section('content')
    <h1>Tableau de bord</h1>
    <p class="gris">Vue d'ensemble de l'activité des étudiants.</p>

    <div class="grille-3 stats bloc">
        <div class="card">
            <div class="chiffre">{{ $nbEtudiants }}</div>
            <p>Étudiants</p>
        </div>
        <div class="card">
            <div class="chiffre">{{ $nbTests }}</div>
            <p>Tests terminés</p>
        </div>
        <div class="card">
            <div class="chiffre">{{ $moyenne ? round($moyenne, 2) : '-' }}<span class="petit">/20</span></div>
            <p>Note moyenne</p>
        </div>
    </div>

    <div class="card">
        <h3>Tests par poste</h3>
        <div class="barres">
            @foreach ($postes as $poste)
                <div>
                    <span>{{ $poste->titre }}</span>
                    <div class="jauge"><i style="width: {{ $postes->max('tests_count') > 0 ? $poste->tests_count / $postes->max('tests_count') * 100 : 0 }}%"></i></div>
                    <span>{{ $poste->tests_count }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection

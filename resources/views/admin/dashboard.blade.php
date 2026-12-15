@extends('layouts.app')

@section('title', 'Administration')

@section('content')
    <h2>Tableau de bord administrateur</h2>

    <div class="etapes chiffres">
        <div class="card"><h3>{{ $nbEtudiants }}</h3><p>Étudiants</p></div>
        <div class="card"><h3>{{ $nbTests }}</h3><p>Tests terminés</p></div>
        <div class="card"><h3>{{ $moyenne ? round($moyenne, 2) : '-' }}/20</h3><p>Note moyenne</p></div>
    </div>

    <div class="card">
        <h3>Tests par poste</h3>
        @foreach ($postes as $poste)
            <p>{{ $poste->titre }} : {{ $poste->tests_count }} test(s)</p>
        @endforeach
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Résultat du QCM')

@section('content')
<div class="card">
    <h2>{{ $test->training ? 'Entraînement' : 'QCM' }} — {{ $test->poste->titre }}</h2>

    @if (session('erreur'))
        <div class="alert-error">{{ session('erreur') }}</div>
    @endif

    <p class="score">Ta note : <strong>{{ $test->note }}/20</strong></p>
    <p>Score global : <strong>{{ $test->score_global }}/100</strong>
        (40% CV {{ $test->cv->score_cv }}/100 + 60% test {{ $test->score_test }}/100)</p>
    <p><a href="/cv/{{ $test->cv_id }}">← Retour à l'analyse du CV</a></p>
</div>

{{-- Nhar 8 : recommandations + entraînement --}}
<div class="card">
    <h3>Recommandations</h3>

    @if (count($test->recommandations ?? []) == 0)
        <p>Bravo, aucune erreur ! Tu maîtrises les compétences de ce test.</p>
    @else
        <p>Tu dois réviser ces compétences :</p>
        <ul>
            @foreach ($test->recommandations as $competence)
                <li>{{ $competence }}</li>
            @endforeach
        </ul>

        <form method="POST" action="/tests/{{ $test->id }}/training">
            @csrf
            <button type="submit" class="btn">M'entraîner sur mes erreurs</button>
        </form>
    @endif
</div>

{{-- ===== Correction ===== --}}
@foreach ($questions as $i => $q)
    <div class="card question {{ $q->reponse_etudiant == $q->bonne_reponse ? 'juste' : 'faux' }}">
        <p class="competence">{{ $q->competence }}</p>
        <h3>{{ $i + 1 }}. {{ $q->enonce }}</h3>

        @if ($q->reponse_etudiant == 4)
            <p>Ta réponse : <strong>temps écoulé</strong> ✘</p>
        @else
            <p>Ta réponse : <strong>{{ $q->choix[$q->reponse_etudiant] ?? '-' }}</strong>
                {{ $q->reponse_etudiant == $q->bonne_reponse ? '✔' : '✘' }}</p>
        @endif

        @if ($q->reponse_etudiant != $q->bonne_reponse)
            <p>Bonne réponse : <strong>{{ $q->choix[$q->bonne_reponse] }}</strong></p>
        @endif

        @if ($q->explication)
            <p class="explication">{{ $q->explication }}</p>
        @endif
    </div>
@endforeach
@endsection

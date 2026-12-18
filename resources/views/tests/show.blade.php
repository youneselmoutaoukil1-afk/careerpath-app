@extends('layouts.app')

@section('title', 'Résultat du QCM')

@section('content')
@if (session('erreur'))
    <div class="alert-error">{{ session('erreur') }}</div>
@endif

@php
    $bonnes = $questions->filter(fn ($q) => $q->reponse_etudiant == $q->bonne_reponse)->count();
    $couleur = $test->note >= 14 ? 'var(--vert)' : ($test->note >= 10 ? 'var(--jaune)' : 'var(--rouge)');
@endphp

<div class="card rapport">
    <div class="anneau" style="--p: {{ $test->note * 5 }}; --c: {{ $couleur }}">
        <div>{{ $test->note }}<small>sur 20</small></div>
    </div>

    <div>
        <span class="competence">{{ $test->training ? 'Entraînement' : 'QCM' }} · {{ $test->poste->titre }}</span>
        <h1>Score global <span class="degrade">{{ $test->score_global }}</span>/100</h1>

        <div class="decomposition">
            <div>
                <span>CV (40 %)</span>
                <div class="jauge"><i style="width: {{ $test->cv->score_cv }}%"></i></div>
                <span>{{ $test->cv->score_cv }}</span>
            </div>
            <div>
                <span>Test (60 %)</span>
                <div class="jauge"><i style="width: {{ $test->score_test }}%"></i></div>
                <span>{{ $test->score_test }}</span>
            </div>
        </div>

        <div class="compteurs">
            <span class="tag tag-vert">✓ {{ $bonnes }} juste(s)</span>
            <span class="tag tag-rouge">✗ {{ $questions->count() - $bonnes }} erreur(s)</span>
            <a href="/cv/{{ $test->cv_id }}" class="tag">← Analyse du CV</a>
        </div>
    </div>
</div>

<div class="card lancer">
    <div>
        <h2>Recommandations</h2>
        @if (count($test->recommandations ?? []) == 0)
            <p>Aucune erreur. Bravo !</p>
        @else
            <p style="margin-bottom:10px">À réviser :</p>
            @foreach ($test->recommandations as $competence)
                <span class="tag">{{ $competence }}</span>
            @endforeach
        @endif
    </div>

    @if (count($test->recommandations ?? []) > 0)
        <form method="POST" action="/tests/{{ $test->id }}/training" class="avec-chargement">
            @csrf
            <button type="submit" class="btn btn-grand">S'entraîner</button>
        </form>
    @endif
</div>

<h2>Correction</h2>

<div class="correction">
    @foreach ($questions as $i => $q)
        <details class="{{ $q->reponse_etudiant == $q->bonne_reponse ? 'juste' : 'faux' }}">
            <summary>
                <span class="marque">{{ $q->reponse_etudiant == $q->bonne_reponse ? '✓' : '✗' }}</span>
                <span>{{ $i + 1 }}. {{ $q->enonce }}</span>
                <span class="competence">{{ $q->competence }}</span>
            </summary>

            <div class="detail">
                @if ($q->reponse_etudiant == 4)
                    <p>Ta réponse : <strong>temps écoulé</strong></p>
                @else
                    <p>Ta réponse : <strong>{{ $q->choix[$q->reponse_etudiant] ?? '-' }}</strong></p>
                @endif

                @if ($q->reponse_etudiant != $q->bonne_reponse)
                    <p>Bonne réponse : <strong>{{ $q->choix[$q->bonne_reponse] }}</strong></p>
                @endif

                @if ($q->explication)
                    <p class="explication">{{ $q->explication }}</p>
                @endif
            </div>
        </details>
    @endforeach
</div>

<div class="chargement" id="chargement" hidden>
    <div>
        <div class="rond"></div>
        <h2>Préparation…</h2>
        <p class="gris">10 à 30 secondes.</p>
    </div>
</div>

<script>
    document.querySelectorAll('.avec-chargement').forEach(function (formulaire) {
        formulaire.addEventListener('submit', function () {
            document.getElementById('chargement').hidden = false;
        });
    });
</script>
@endsection

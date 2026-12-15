@extends('layouts.app')

@section('title', 'QCM')

@section('content')
<div class="card question">
    <div class="question-haut">
        <span>{{ $test->training ? 'Entraînement' : 'QCM' }} — {{ $test->poste->titre }}</span>
        <span>Question {{ $numero }} / {{ $total }}</span>
    </div>

    {{-- Barre de progression --}}
    <div class="jauge"><i style="width: {{ ($numero - 1) / $total * 100 }}%"></i></div>

    {{-- Chrono anti-triche --}}
    <p class="chrono">Temps restant : <strong id="secondes">{{ $reste }}</strong> s</p>

    @if (session('erreur'))
        <div class="alert-error">{{ session('erreur') }}</div>
    @endif

    <p class="competence">{{ $question->competence }}</p>
    <h3>{{ $question->enonce }}</h3>

    <form id="form-question" method="POST" action="/tests/{{ $test->id }}/repondre">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">

        @foreach ($question->choix as $numeroChoix => $texte)
            <label class="choix">
                <input type="radio" name="reponse" value="{{ $numeroChoix }}">
                {{ $texte }}
            </label>
        @endforeach

        <button type="submit" class="btn">Valider et continuer</button>
    </form>

    <p class="petit">Une seule question à la fois, pas de retour en arrière.
        Si le temps est écoulé, la question compte comme fausse.</p>
</div>

{{-- Compte à rebours : quand il arrive à 0, la réponse est envoyée automatiquement.
     (Laravel vérifie aussi le temps côté serveur.) --}}
<script>
    let reste = {{ $reste }};
    const affichage = document.getElementById('secondes');

    const minuteur = setInterval(function () {
        reste = reste - 1;
        affichage.textContent = reste;

        if (reste <= 5) {
            affichage.classList.add('urgent');
        }

        if (reste <= 0) {
            clearInterval(minuteur);
            document.getElementById('form-question').submit();
        }
    }, 1000);
</script>
@endsection

@extends('layouts.app')

@section('title', 'QCM')

@section('body_class', 'examen')

@section('content')
<div class="examen-haut">
    <div class="examen-titre">
        <img src="{{ asset('images/logo.svg') }}" alt="" width="30" height="30">
        <div>
            <strong>{{ $test->training ? 'Entraînement' : 'QCM' }} · {{ $test->poste->titre }}</strong>
            Question {{ $numero }} / {{ $total }}
        </div>
    </div>

    <div class="anneau chrono" id="chrono" style="--p: {{ $reste / 30 * 100 }}">
        <div id="secondes">{{ $reste }}</div>
    </div>
</div>

<div class="segments">
    @for ($i = 1; $i <= $total; $i++)
        <i class="{{ $i < $numero ? 'fait' : ($i == $numero ? 'actuel' : '') }}"></i>
    @endfor
</div>

@if (session('erreur'))
    <div class="alert-error">{{ session('erreur') }}</div>
@endif

<form id="form-question" method="POST" action="/tests/{{ $test->id }}/repondre">
    @csrf
    <input type="hidden" name="question_id" value="{{ $question->id }}">

    <div class="question-zone">
        <span class="competence">{{ $question->competence }}</span>
        <h1 class="enonce">{{ $question->enonce }}</h1>

        <div class="choix-liste">
            @foreach ($question->choix as $numeroChoix => $texte)
                <label class="choix-carte">
                    <input type="radio" name="reponse" value="{{ $numeroChoix }}">
                    <span class="lettre">{{ ['A', 'B', 'C', 'D'][$numeroChoix] }}</span>
                    {{ $texte }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="examen-bas">
        <p class="touches"><kbd>A</kbd> <kbd>B</kbd> <kbd>C</kbd> <kbd>D</kbd> puis <kbd>Entrée</kbd></p>
        <button type="submit" class="btn btn-grand">Valider</button>
    </div>
</form>

<script>
    let reste = {{ $reste }};
    const affichage = document.getElementById('secondes');
    const chrono = document.getElementById('chrono');

    const minuteur = setInterval(function () {
        reste = reste - 1;
        affichage.textContent = reste;
        chrono.style.setProperty('--p', reste / 30 * 100);

        if (reste <= 5) {
            chrono.classList.add('urgent');
        }

        if (reste <= 0) {
            clearInterval(minuteur);
            document.getElementById('form-question').submit();
        }
    }, 1000);

    document.addEventListener('keydown', function (e) {
        const position = ['a', 'b', 'c', 'd'].indexOf(e.key.toLowerCase());
        const choix = document.querySelectorAll('input[name=reponse]');

        if (position >= 0 && choix[position]) {
            choix[position].checked = true;
        }

        if (e.key === 'Enter' && document.querySelector('input[name=reponse]:checked')) {
            e.preventDefault();
            document.getElementById('form-question').submit();
        }
    });
</script>
@endsection

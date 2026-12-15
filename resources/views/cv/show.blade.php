@extends('layouts.app')

@section('title', 'Analyse du CV')

@section('content')
<div class="card">
    <h2>Analyse du CV — {{ $cv->poste->titre }}</h2>

    @if (session('erreur'))
        <div class="alert-error">{{ session('erreur') }}</div>
    @endif

    @if ($cv->analyse)
        <p class="score">Score du CV : <strong>{{ $cv->score_cv }}/100</strong></p>
        <p>{{ $cv->analyse['resume'] ?? '' }}</p>
    @else
        <p>Ce CV n'a pas encore été analysé par l'IA.</p>
    @endif

    {{-- Bouton pour (re)lancer l'analyse --}}
    <form method="POST" action="/cv/{{ $cv->id }}/analyser">
        @csrf
        <button type="submit" class="btn">
            {{ $cv->analyse ? 'Relancer l\'analyse' : 'Analyser avec l\'IA' }}
        </button>
    </form>
</div>

@if ($cv->analyse)
    <div class="etapes">
        <div class="card">
            <h3>Compétences trouvées</h3>
            <ul>
                @forelse ($cv->analyse['competences_trouvees'] ?? [] as $c)
                    <li>{{ $c }}</li>
                @empty
                    <li>Aucune</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <h3>Compétences manquantes</h3>
            <ul>
                @forelse ($cv->analyse['competences_manquantes'] ?? [] as $c)
                    <li>{{ $c }}</li>
                @empty
                    <li>Aucune</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="etapes">
        <div class="card">
            <h3>Points forts</h3>
            <ul>
                @foreach ($cv->analyse['points_forts'] ?? [] as $p)
                    <li>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        <div class="card">
            <h3>Conseils</h3>
            <ul>
                @foreach ($cv->analyse['conseils'] ?? [] as $c)
                    <li>{{ $c }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Nhar 7 : le QCM --}}
    <div class="card">
        <h3>Teste tes compétences</h3>
        <p>L'IA va créer un QCM de 10 questions sur les compétences du poste (ça prend environ 30 secondes).</p>

        <form method="POST" action="/cv/{{ $cv->id }}/test">
            @csrf
            <button type="submit" class="btn">Passer le test</button>
        </form>

        @foreach ($tests as $test)
            <p>
                Test du {{ $test->created_at->format('d/m/Y H:i') }} —
                @if ($test->statut == 'termine')
                    note : {{ $test->note }}/20
                @else
                    pas encore terminé
                @endif
                — <a href="/tests/{{ $test->id }}">Ouvrir</a>
            </p>
        @endforeach
    </div>
@endif
@endsection

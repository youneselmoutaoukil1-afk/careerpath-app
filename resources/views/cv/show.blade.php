@extends('layouts.app')

@section('title', 'Analyse du CV')

@section('content')
@if (session('erreur'))
    <div class="alert-error">{{ session('erreur') }}</div>
@endif

<div class="{{ $cv->analyse ? 'haut-analyse' : '' }}">
<div class="card rapport">
    <div class="anneau" style="--p: {{ $cv->score_cv }}">
        <div>{{ $cv->analyse ? $cv->score_cv : '?' }}<small>score CV</small></div>
    </div>

    <div>
        <div class="rapport-haut">
            <div>
                <span class="competence">{{ $cv->poste->titre }}</span>
                @if (! empty($cv->analyse['hors_ligne']))
                    <span class="competence">Hors ligne</span>
                @endif
            </div>
            <form method="POST" action="/cv/{{ $cv->id }}/analyser" class="avec-chargement">
                @csrf
                <button type="submit" class="btn btn-clair">
                    {{ $cv->analyse ? 'Relancer' : 'Analyser' }}
                </button>
            </form>
        </div>

        <h1>Analyse du CV</h1>
        <p class="gris">{{ $cv->analyse['resume'] ?? 'Pas encore analysé.' }}</p>
    </div>
</div>

@if ($cv->analyse)
    <div class="carte-test">
        <span class="etape-suivante">
            <span class="point-vivant"></span>
            Étape suivante
        </span>
        <h2>Passe le QCM</h2>
        <p>10 questions · 30 s chacune</p>
        <form method="POST" action="/cv/{{ $cv->id }}/test" class="avec-chargement">
            @csrf
            <button type="submit" class="btn btn-orange btn-grand btn-pulse">
                Commencer le test
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </button>
        </form>
    </div>
@endif
</div>

@if ($cv->analyse)
    <div class="grille-2">
        <div class="card">
            <h3>Compétences trouvées</h3>
            @forelse ($cv->analyse['competences_trouvees'] ?? [] as $c)
                <span class="tag tag-vert">✓ {{ $c }}</span>
            @empty
                <p class="gris">Aucune</p>
            @endforelse
        </div>

        <div class="card">
            <h3>À travailler</h3>
            @forelse ($cv->analyse['competences_manquantes'] ?? [] as $c)
                <span class="tag tag-rouge">✗ {{ $c }}</span>
            @empty
                <p class="gris">Aucune</p>
            @endforelse
        </div>
    </div>

    <div class="grille-2">
        <div class="card">
            <h3>Points forts</h3>
            <ul class="liste">
                @foreach ($cv->analyse['points_forts'] ?? [] as $p)
                    <li>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        <div class="card">
            <h3>Conseils</h3>
            <ul class="liste conseils">
                @foreach ($cv->analyse['conseils'] ?? [] as $c)
                    <li>{{ $c }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    @if ($tests->count() > 0)
        <div class="card">
            <h3>Mes tests</h3>
            @foreach ($tests as $test)
                <div class="ligne">
                    <span>{{ $test->training ? 'Entraînement' : 'Test' }} · {{ $test->created_at->format('d/m/Y H:i') }}</span>
                    @if ($test->statut == 'termine')
                        <span class="badge">{{ $test->note }}/20</span>
                    @else
                        <span class="badge badge-clair">en cours</span>
                    @endif
                    <a href="/tests/{{ $test->id }}">Ouvrir</a>
                </div>
            @endforeach
        </div>
    @endif
@endif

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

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

    <div class="card">
        <h3>Mes CV ({{ $cvs->count() }})</h3>
        @forelse ($cvs as $cv)
            <div class="ligne">
                <span>{{ $cv->poste->titre }}</span>
                <span class="badge">{{ $cv->score_cv }}/100</span>
                <a href="/cv/{{ $cv->id }}">Voir l'analyse</a>
            </div>
        @empty
            <p>Aucun CV pour le moment.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Mes tests ({{ $tests->count() }})</h3>
        @forelse ($tests as $test)
            <div class="ligne">
                <span>{{ $test->training ? 'Entraînement' : 'Test' }} — {{ $test->poste->titre }}</span>
                <span class="badge">{{ $test->note ?? '-' }}/20</span>
                <span class="badge badge-clair">global {{ $test->score_global ?? '-' }}/100</span>
                <a href="/tests/{{ $test->id }}">Voir</a>
            </div>
        @empty
            <p>Aucun test pour le moment.</p>
        @endforelse
    </div>
@endsection

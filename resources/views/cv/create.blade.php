@extends('layouts.app')

@section('title', 'Nouvelle analyse')

@section('content')
<div class="card" style="max-width: 550px; margin: auto;">
    <h2>Nouvelle analyse de CV</h2>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    {{-- enctype obligatoire pour envoyer un fichier --}}
    <form method="POST" action="/cv" enctype="multipart/form-data">
        @csrf

        <label>Quel poste vises-tu ?</label>
        <select name="poste_id" required>
            <option value="">-- Choisir un poste --</option>
            @foreach ($postes as $poste)
                <option value="{{ $poste->id }}" @selected(old('poste_id') == $poste->id)>
                    {{ $poste->titre }}
                </option>
            @endforeach
        </select>

        <label>Ton CV (PDF, 5 Mo maximum)</label>
        <input type="file" name="cv" accept=".pdf" required>

        <br><br>
        <button type="submit" class="btn">Envoyer mon CV</button>
    </form>
</div>
@endsection

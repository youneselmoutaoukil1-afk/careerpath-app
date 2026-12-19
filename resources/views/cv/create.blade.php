@extends('layouts.app')

@section('title', 'Nouvelle analyse')

@section('content')
<div class="entete">
    <div>
        <h1>Nouvelle analyse</h1>
        <p class="gris">Choisis un poste, dépose ton CV.</p>
    </div>
</div>

@if ($errors->any())
    <div class="alert-error">
        @foreach ($errors->all() as $erreur)
            <p>{{ $erreur }}</p>
        @endforeach
    </div>
@endif

<form id="form-cv" method="POST" action="/cv" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <h3>Poste visé</h3>
        @php
            $familles = [
                'Développement' => ['Développeur Front-end', 'Développeur Back-end', 'Développeur Full-stack', 'Développeur Mobile', 'Développeur Java', 'Développeur Python'],
                'Data & IA' => ['Data Analyst', 'Data Scientist'],
                'Infrastructure & sécurité' => ['Administrateur Systèmes et Réseaux', 'Ingénieur DevOps', 'Ingénieur Cloud', 'Analyste Cybersécurité', 'Technicien Support'],
                'Design & qualité' => ['UI/UX Designer', 'Testeur QA'],
                'Gestion' => ['Chef de projet IT'],
            ];
            $groupes = array_fill_keys(array_keys($familles), []);
            foreach ($postes as $poste) {
                $famille = 'Autres';
                foreach ($familles as $nom => $titres) {
                    if (in_array($poste->titre, $titres)) {
                        $famille = $nom;
                    }
                }
                $groupes[$famille][] = $poste;
            }
            $groupes = array_filter($groupes);
            $choisi = $postes->firstWhere('id', old('poste_id'));
        @endphp

        <details class="menu-postes" id="menu-postes">
            <summary>
                <span id="poste-choisi" class="{{ $choisi ? '' : 'vide' }}">{{ $choisi ? $choisi->titre : 'Choisis un poste' }}</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </summary>

            <div class="liste-postes">
                @foreach ($groupes as $famille => $liste)
                    <p class="famille">{{ $famille }}</p>
                    @foreach ($liste as $poste)
                        <label class="option-poste">
                            <input type="radio" name="poste_id" value="{{ $poste->id }}" data-titre="{{ $poste->titre }}" @checked(old('poste_id') == $poste->id)>
                            <span>{{ $poste->titre }}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                        </label>
                    @endforeach
                @endforeach
            </div>
        </details>
    </div>

    <div class="card">
        <h3>CV</h3>
        <label class="depot" id="depot">
            <input type="file" id="cv" name="cv" accept=".pdf" required>
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15l3-3 3 3"/></svg>
            <strong>Choisir un PDF</strong>
            <span class="petit">5 Mo maximum</span>
            <span class="nom-fichier" id="nom-fichier"></span>
        </label>

        <div class="envoyer">
            <button type="submit" class="btn btn-grand">Analyser</button>
        </div>
    </div>
</form>

<div class="chargement" id="chargement" hidden>
    <div>
        <div class="rond"></div>
        <h2>Analyse en cours…</h2>
        <p class="gris">10 à 30 secondes.</p>
    </div>
</div>

<script>
    const champ = document.getElementById('cv');

    champ.addEventListener('change', function () {
        if (champ.files.length > 0) {
            document.getElementById('nom-fichier').textContent = champ.files[0].name;
            document.getElementById('depot').classList.add('plein');
        }
    });

    const menu = document.getElementById('menu-postes');

    menu.querySelectorAll('input[name="poste_id"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const texte = document.getElementById('poste-choisi');
            texte.textContent = radio.dataset.titre;
            texte.classList.remove('vide');
            menu.classList.remove('erreur');
            menu.open = false;
        });
    });

    document.addEventListener('click', function (e) {
        if (! menu.contains(e.target)) {
            menu.open = false;
        }
    });

    document.getElementById('form-cv').addEventListener('submit', function (e) {
        if (! menu.querySelector('input:checked')) {
            e.preventDefault();
            menu.classList.add('erreur');
            menu.open = true;
            return;
        }
        document.getElementById('chargement').hidden = false;
    });
</script>
@endsection

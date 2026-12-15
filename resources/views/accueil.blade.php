@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    {{-- ===== Bandeau principal ===== --}}
    <section class="hero">
        <span class="pastille">Analyse de CV par IA · QCM · Score</span>

        <h1>Découvre si ton CV est prêt pour le poste visé</h1>
        <p>L'IA lit ton CV, te teste sur les compétences du poste et te montre exactement quoi travailler.</p>

        @guest
            <a href="/inscription" class="btn btn-grand">Créer mon compte</a>
            <a href="/connexion" class="lien-clair">J'ai déjà un compte</a>
        @endguest
        @auth
            <a href="/cv/nouveau" class="btn btn-grand">Analyser mon CV</a>
            <a href="/profil" class="lien-clair">Voir mon profil</a>
        @endauth

        {{-- Aperçu de ce que l'étudiant obtient --}}
        <div class="apercu">
            <div class="card">
                <p class="petit">Score global</p>
                <div class="anneau"><div>62</div></div>
                <p class="petit">40 % CV + 60 % test</p>
            </div>
            <div class="card">
                <p class="petit">Compétences trouvées</p>
                <span class="tag">Flutter</span>
                <span class="tag">Java</span>
                <span class="tag">API REST</span>

                <p class="petit">À travailler</p>
                <span class="tag tag-vide">Git</span>
                <span class="tag tag-vide">Tests</span>

                <p class="petit">Dernier QCM</p>
                <div class="jauge"><i style="width: 60%"></i></div>
                <p class="petit">12 / 20</p>
            </div>
        </div>
    </section>

    {{-- ===== Le parcours en 4 étapes ===== --}}
    <section class="parcours">
        <h2>Ton parcours en 4 étapes</h2>

        <ol class="chemin">
            <li>
                <img src="{{ asset('images/etape-cv.svg') }}" alt="">
                <h3>Dépose ton CV</h3>
                <p>Un PDF et le poste visé : Front-end, Back-end, Data, Mobile…</p>
            </li>
            <li>
                <img src="{{ asset('images/etape-analyse.svg') }}" alt="">
                <h3>L'IA l'analyse</h3>
                <p>Compétences trouvées, compétences manquantes et conseils.</p>
            </li>
            <li>
                <img src="{{ asset('images/etape-qcm.svg') }}" alt="">
                <h3>Passe le QCM</h3>
                <p>10 questions créées pour toi sur les compétences du poste.</p>
            </li>
            <li>
                <img src="{{ asset('images/etape-resultat.svg') }}" alt="">
                <h3>Progresse</h3>
                <p>Ta note, ton score global et un entraînement sur tes erreurs.</p>
            </li>
        </ol>
    </section>

    {{-- ===== Le calcul du score ===== --}}
    <section class="formule card">
        <div>
            <h2>Comment on calcule ton score</h2>
            <p>Le CV montre ce que tu as fait, le test montre ce que tu sais faire.
               Le test compte donc un peu plus.</p>
        </div>
        <div class="barre-score">
            <div class="part-cv">CV<br><strong>40 %</strong></div>
            <div class="part-test">Test<br><strong>60 %</strong></div>
        </div>
    </section>

@endsection

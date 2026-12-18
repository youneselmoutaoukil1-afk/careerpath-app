@extends('layouts.app')

@section('title', 'Accueil')

@section('body_class', 'accueil')

@section('content')

    <section class="hero">
        <div class="hero-texte">
            <span class="pastille"><b>IA</b> Analyse · QCM · Score</span>

            <h1>Ton CV passe<br><span class="degrade-chaud">le test.</span></h1>
            <p class="intro">L'IA lit ton CV, te teste sur le poste visé et te dit quoi travailler.</p>

            <div class="hero-actions">
                @guest
                    <a href="/inscription" class="btn btn-grand btn-orange">Commencer</a>
                    <a href="/connexion" class="btn btn-clair btn-grand">Se connecter</a>
                @endguest
                @auth
                    <a href="/cv/nouveau" class="btn btn-grand btn-orange">Nouvelle analyse</a>
                    <a href="/profil" class="btn btn-clair btn-grand">Mon profil</a>
                @endauth
            </div>
        </div>

        <div class="scene" aria-label="Exemple : un CV analysé par l'IA">
            <div class="cv-papier">
                <aside class="cv-cote">
                    <span class="cv-photo">
                        <svg viewBox="0 0 40 40"><circle cx="20" cy="15" r="7"/><path d="M6 38c0-8 6-12 14-12s14 4 14 12z"/></svg>
                    </span>

                    <p class="cv-rubrique">Contact</p>
                    <p class="cv-contact"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg><i></i></p>
                    <p class="cv-contact"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><i></i></p>
                    <p class="cv-contact"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z"/></svg><i></i></p>

                    <p class="cv-rubrique">Compétences</p>
                    <div class="cv-ronds">
                        <span>PHP</span>
                        <span>SQL</span>
                        <span>HTML</span>
                        <span>CSS</span>
                    </div>
                </aside>

                <div class="cv-corps">
                    <div class="cv-bandeau">
                        <strong>Younes El Moutaouakkil</strong>
                        <small>Développeur Web</small>
                    </div>

                    <div class="cv-contenu">
                        <p class="cv-rubrique">Formation</p>
                        <p class="cv-ecole">DUT Génie Informatique</p>
                        <i class="cv-ligne" style="width: 70%"></i>

                        <p class="cv-rubrique">Compétences pro</p>
                        <div class="cv-tags">
                            <span>Laravel</span><span>MySQL</span><span>API</span>
                        </div>

                        <p class="cv-rubrique">Expérience</p>
                        <p class="cv-ecole">Stage · Agence web</p>
                        <i class="cv-ligne" style="width: 92%"></i>
                        <i class="cv-ligne" style="width: 78%"></i>
                        <i class="cv-ligne" style="width: 85%"></i>
                        <i class="cv-ligne" style="width: 60%"></i>
                    </div>
                </div>

                <span class="cv-scan"></span>
            </div>
            <span class="crayon" aria-hidden="true"></span>

            <div class="bulle bulle-1"><b class="ok">✓</b> Laravel trouvé</div>
            <div class="bulle bulle-2"><b class="ko">✗</b> Git manquant</div>
            <div class="bulle bulle-3">
                <div class="anneau anneau-orange" style="--p: 74"><div>74</div></div>
                <span>Score<br><small>global</small></span>
            </div>
            <div class="bulle bulle-4">⏱ QCM · 10 questions</div>
        </div>
    </section>

    <section class="section">
        <h2 class="centre">Comment ça marche</h2>

        <div class="bento">
            <article class="tuile tuile-large">
                <span class="numero">1</span>
                <h3>Dépose ton CV</h3>
                <div class="mini-depot">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                    <span>CV_Younes.pdf</span>
                    <b>Développeur Web</b>
                </div>
            </article>

            <article class="tuile">
                <span class="numero">2</span>
                <h3>L'IA l'analyse</h3>
                <div>
                    <span class="tag tag-vert">✓ PHP</span><span class="tag tag-vert">✓ Laravel</span>
                    <span class="tag tag-rouge">✗ Git</span><span class="tag tag-rouge">✗ API REST</span>
                </div>
            </article>

            <article class="tuile">
                <span class="numero">3</span>
                <h3>Passe le QCM</h3>
                <div class="mini-qcm">
                    <div class="anneau anneau-mini" style="--p: 64; --c: var(--cyan)"><div>19</div></div>
                    <div class="segments"><i class="fait"></i><i class="fait"></i><i class="actuel"></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>
            </article>

            <article class="tuile">
                <span class="numero">4</span>
                <h3>Ton score</h3>
                <div class="mini-score">
                    <div class="anneau anneau-orange anneau-mini" style="--p: 74"><div>74</div></div>
                    <span>40 % CV<br>60 % test</span>
                </div>
            </article>

            <article class="tuile">
                <span class="numero">5</span>
                <h3>Entraîne-toi</h3>
                <div class="mini-train">
                    <span class="tag">Git</span><span class="tag">API REST</span>
                    <span class="fleche">→</span>
                    <span class="badge">Nouveau QCM</span>
                </div>
            </article>
        </div>
    </section>

    <section class="section appel">
        <h2>Prêt à connaître ton vrai niveau ?</h2>
        @guest
            <a href="/inscription" class="btn btn-grand btn-orange">Créer mon compte</a>
        @endguest
        @auth
            <a href="/cv/nouveau" class="btn btn-grand btn-orange">Analyser mon CV</a>
        @endauth
    </section>

@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // Anti-triche : temps pour répondre à UNE question (en secondes)
    const DUREE_QUESTION = 30;

    // Valeur enregistrée quand le temps est écoulé (les choix vont de 0 à 3)
    const TEMPS_ECOULE = 4;

    // Nhar 7 : créer un QCM à partir d'un CV analysé
    public function store(Cv $cv)
    {
        if ($cv->user_id != auth()->id()) {
            abort(403);
        }

        if (! $cv->analyse) {
            return redirect('/cv/' . $cv->id)->with('erreur', "Analyse d'abord le CV avec l'IA.");
        }

        $manquantes = $cv->analyse['competences_manquantes'] ?? [];

        return $this->genererQcm($cv, $manquantes, false);
    }

    // Nhar 8 : entraînement sur les compétences où l'étudiant s'est trompé
    public function training(Test $test)
    {
        if ($test->user_id != auth()->id()) {
            abort(403);
        }

        $faibles = $test->recommandations ?? [];

        if (count($faibles) == 0) {
            return redirect('/tests/' . $test->id)->with('success', 'Aucune erreur : rien à travailler !');
        }

        return $this->genererQcm($test->cv, $faibles, true);
    }

    // Demander le QCM à l'IA et l'enregistrer (utilisé par store() et training())
    private function genererQcm(Cv $cv, array $competencesCiblees, bool $training)
    {
        set_time_limit(120); // l'IA peut prendre jusqu'à 1 minute

        $poste = $cv->poste;
        $competences = implode(', ', $poste->competences);
        $cibles = implode(', ', $competencesCiblees);

        if ($training) {
            $focus = "TOUTES les questions portent UNIQUEMENT sur ces compétences (ses points faibles) : {$cibles}.";
        } else {
            $focus = "Insiste sur les compétences qui manquent dans son CV : {$cibles}.";
        }

        // La consigne envoyée à l'IA
        $consigne = "Crée un QCM de 10 questions en français pour un étudiant qui vise le poste : {$poste->titre}.
Compétences du poste : {$competences}.
{$focus}
Niveau : étudiant en 1ère année d'informatique (DUT).
Chaque question a 4 choix et une seule bonne réponse.
Réponds UNIQUEMENT en JSON avec exactement ce format :
{
  \"questions\": [
    {
      \"competence\": \"la compétence testée\",
      \"enonce\": \"la question\",
      \"choix\": [\"choix 0\", \"choix 1\", \"choix 2\", \"choix 3\"],
      \"bonne_reponse\": numéro du bon choix (0, 1, 2 ou 3),
      \"explication\": \"une phrase qui explique la bonne réponse\"
    }
  ]
}";

        $resultat = $this->appelerGemini([['text' => $consigne]]);

        if (is_string($resultat)) {
            return redirect('/cv/' . $cv->id)->with('erreur', $resultat);
        }

        // 1) Créer le test dans la table tests
        $test = Test::create([
            'user_id' => auth()->id(),
            'cv_id' => $cv->id,
            'poste_id' => $cv->poste_id,
            'training' => $training,
            'statut' => 'en_cours',
        ]);

        // 2) Créer les questions avec la relation hasMany (C4)
        foreach ($resultat['questions'] ?? [] as $q) {
            // On garde seulement les questions bien formées (4 choix)
            if (! isset($q['enonce'], $q['choix'], $q['bonne_reponse']) || count($q['choix']) != 4) {
                continue;
            }

            // Anti-triche : on mélange les choix (shuffle)
            // puis on retrouve la nouvelle position de la bonne réponse
            $bonneReponse = $q['choix'][(int) $q['bonne_reponse']] ?? null;
            if ($bonneReponse === null) {
                continue;
            }
            $choix = $q['choix'];
            shuffle($choix);

            $test->questions()->create([
                'competence' => $q['competence'] ?? $poste->titre,
                'enonce' => $q['enonce'],
                'choix' => $choix,
                'bonne_reponse' => array_search($bonneReponse, $choix),
                'explication' => $q['explication'] ?? null,
            ]);
        }

        if ($test->questions()->count() == 0) {
            $test->delete();

            return redirect('/cv/' . $cv->id)->with('erreur', "L'IA n'a pas créé de questions. Réessaie.");
        }

        return redirect('/tests/' . $test->id);
    }

    // Afficher la question en cours (une seule à la fois), ou le résultat
    public function show(Test $test)
    {
        if ($test->user_id != auth()->id()) {
            abort(403);
        }

        // Test terminé : on affiche le résultat
        if ($test->statut == 'termine') {
            $questions = $test->questions;

            return view('tests.show', compact('test', 'questions'));
        }

        // La question en cours = la première question sans réponse
        $question = $test->questions()->whereNull('reponse_etudiant')->orderBy('id')->first();

        // Plus de question : on calcule la note
        if (! $question) {
            return $this->terminer($test);
        }

        // Première fois qu'on affiche cette question : on note l'heure
        if (! $question->affichee_a) {
            $question->affichee_a = now();
            $question->save();
        }

        // Temps restant (rafraîchir la page ne remet PAS le chrono à zéro)
        $ecoule = now()->timestamp - $question->affichee_a->timestamp;
        $reste = self::DUREE_QUESTION - $ecoule;

        // Temps dépassé (ex : il a fermé la page) : la question compte comme fausse
        if ($reste <= 0) {
            $question->reponse_etudiant = self::TEMPS_ECOULE;
            $question->save();

            return redirect('/tests/' . $test->id);
        }

        $total = $test->questions()->count();
        $numero = $test->questions()->whereNotNull('reponse_etudiant')->count() + 1;

        return view('tests.question', compact('test', 'question', 'reste', 'numero', 'total'));
    }

    // Enregistrer la réponse à la question en cours
    public function repondre(Request $request, Test $test)
    {
        if ($test->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'question_id' => ['required', 'integer'],
            'reponse' => ['nullable', 'integer', 'between:0,3'],
        ]);

        $question = $test->questions()->find($request->input('question_id'));

        // Anti-triche : pas de retour en arrière
        // (question d'un autre test, ou déjà répondue => on refuse)
        if (! $question || $question->reponse_etudiant !== null || ! $question->affichee_a) {
            return redirect('/tests/' . $test->id);
        }

        $ecoule = now()->timestamp - $question->affichee_a->timestamp;
        $reponse = $request->input('reponse');

        if ($reponse === null) {
            // Pas de réponse : c'est normal seulement si le chrono est fini
            if ($ecoule < self::DUREE_QUESTION - 2) {
                return redirect('/tests/' . $test->id)->with('erreur', 'Choisis une réponse.');
            }
            $question->reponse_etudiant = self::TEMPS_ECOULE;
        } elseif ($ecoule > self::DUREE_QUESTION + 5) {
            // Anti-triche : réponse envoyée trop tard (5 s de marge pour le réseau)
            $question->reponse_etudiant = self::TEMPS_ECOULE;
        } else {
            $question->reponse_etudiant = (int) $reponse;
        }

        $question->save();

        // On passe à la question suivante (ou au résultat)
        return redirect('/tests/' . $test->id);
    }

    // Calculer la note, le score global et les recommandations
    private function terminer(Test $test)
    {
        $questions = $test->questions;

        // Compter les bonnes réponses et noter les compétences ratées
        $bonnes = 0;
        $faibles = [];

        foreach ($questions as $q) {
            if ($q->reponse_etudiant == $q->bonne_reponse) {
                $bonnes++;
            } else {
                $faibles[] = $q->competence;
            }
        }

        $total = $questions->count();

        // Note sur 20 et score du test sur 100
        $test->note = round($bonnes / $total * 20, 2);
        $test->score_test = round($bonnes / $total * 100);

        // Nhar 8 : Score global = 40% CV + 60% test (consigne du projet)
        $test->score_global = round(0.4 * $test->cv->score_cv + 0.6 * $test->score_test);

        // Nhar 8 : recommandations = compétences ratées (sans doublons)
        $test->recommandations = array_values(array_unique($faibles));

        $test->statut = 'termine';
        $test->save();

        return redirect('/tests/' . $test->id)
            ->with('success', "Test terminé : {$bonnes} bonne(s) réponse(s) sur {$total}.");
    }
}

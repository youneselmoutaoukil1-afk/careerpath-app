<?php

namespace App\Http\Controllers;

use App\Models\BanqueQuestion;
use App\Models\Cv;
use App\Models\Poste;
use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    const DUREE_QUESTION = 30;

    const TEMPS_ECOULE = 4;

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

    private function genererQcm(Cv $cv, array $competencesCiblees, bool $training)
    {
        set_time_limit(120);

        $poste = $cv->poste;
        $competences = implode(', ', $poste->competences);
        $cibles = implode(', ', $competencesCiblees);

        if ($training) {
            $focus = "TOUTES les questions portent UNIQUEMENT sur ces compétences (ses points faibles) : {$cibles}.";
        } else {
            $focus = "Insiste sur les compétences qui manquent dans son CV : {$cibles}.";
        }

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
        $horsLigne = false;

        $erreurIa = '';

        if (is_string($resultat)) {
            $erreurIa = $resultat;
            $resultat = $this->questionsSansIa($poste, $competencesCiblees, $training);
            $horsLigne = true;
        }

        $test = Test::create([
            'user_id' => auth()->id(),
            'cv_id' => $cv->id,
            'poste_id' => $cv->poste_id,
            'training' => $training,
            'statut' => 'en_cours',
        ]);

        foreach ($resultat['questions'] ?? [] as $q) {
            if (! isset($q['enonce'], $q['choix'], $q['bonne_reponse']) || count($q['choix']) != 4) {
                continue;
            }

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

        if ($horsLigne) {
            return redirect('/tests/' . $test->id)
                ->with('success', "L'IA n'est pas disponible ($erreurIa) : ce QCM vient de la banque de questions.");
        }

        return redirect('/tests/' . $test->id);
    }

    private function questionsSansIa(Poste $poste, array $cibles, bool $training)
    {
        $competences = $training ? $cibles : $poste->competences;

        $questions = BanqueQuestion::whereIn('competence', $competences)->inRandomOrder()->take(10)->get();

        if ($questions->count() == 0) {
            $questions = BanqueQuestion::whereIn('competence', $poste->competences)->inRandomOrder()->take(10)->get();
        }

        return ['questions' => $questions->toArray()];
    }

    public function show(Test $test)
    {
        if ($test->user_id != auth()->id()) {
            abort(403);
        }

        if ($test->statut == 'termine') {
            $questions = $test->questions;

            return view('tests.show', compact('test', 'questions'));
        }

        $question = $test->questions()->whereNull('reponse_etudiant')->orderBy('id')->first();

        if (! $question) {
            return $this->terminer($test);
        }

        if (! $question->affichee_a) {
            $question->affichee_a = now();
            $question->save();
        }

        $ecoule = now()->timestamp - $question->affichee_a->timestamp;
        $reste = self::DUREE_QUESTION - $ecoule;

        if ($reste <= 0) {
            $question->reponse_etudiant = self::TEMPS_ECOULE;
            $question->save();

            return redirect('/tests/' . $test->id);
        }

        $total = $test->questions()->count();
        $numero = $test->questions()->whereNotNull('reponse_etudiant')->count() + 1;

        return view('tests.question', compact('test', 'question', 'reste', 'numero', 'total'));
    }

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

        if (! $question || $question->reponse_etudiant !== null || ! $question->affichee_a) {
            return redirect('/tests/' . $test->id);
        }

        $ecoule = now()->timestamp - $question->affichee_a->timestamp;
        $reponse = $request->input('reponse');

        if ($reponse === null) {
            if ($ecoule < self::DUREE_QUESTION - 2) {
                return redirect('/tests/' . $test->id)->with('erreur', 'Choisis une réponse.');
            }
            $question->reponse_etudiant = self::TEMPS_ECOULE;
        } elseif ($ecoule > self::DUREE_QUESTION + 5) {
            $question->reponse_etudiant = self::TEMPS_ECOULE;
        } else {
            $question->reponse_etudiant = (int) $reponse;
        }

        $question->save();

        return redirect('/tests/' . $test->id);
    }

    private function terminer(Test $test)
    {
        $questions = $test->questions;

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

        $test->note = round($bonnes / $total * 20, 2);
        $test->score_test = round($bonnes / $total * 100);

        $test->score_global = round(0.4 * $test->cv->score_cv + 0.6 * $test->score_test);

        $test->recommandations = array_values(array_unique($faibles));

        $test->statut = 'termine';
        $test->save();

        return redirect('/tests/' . $test->id)
            ->with('success', "Test terminé : {$bonnes} bonne(s) réponse(s) sur {$total}.");
    }
}

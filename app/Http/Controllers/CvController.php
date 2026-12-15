<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    // Afficher le formulaire : choisir un poste + déposer le CV
    public function create()
    {
        $postes = Poste::orderBy('titre')->get();

        return view('cv.create', compact('postes'));
    }

    // Enregistrer le CV puis l'envoyer à l'IA
    public function store(Request $request)
    {
        // Validation (TP1) : poste obligatoire, fichier PDF de 5 Mo maximum
        $validated = $request->validate([
            'poste_id' => ['required', 'exists:postes,id'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'poste_id.required' => 'Choisis un poste.',
            'cv.required' => 'Ajoute ton CV.',
            'cv.mimes' => 'Le CV doit être un fichier PDF.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',
        ]);

        // On enregistre le PDF dans storage/app/private/cvs
        $chemin = $request->file('cv')->store('cvs');

        // On enregistre le CV dans la table cvs (C3)
        $cv = Cv::create([
            'user_id' => $request->user()->id,
            'poste_id' => $validated['poste_id'],
            'fichier' => $chemin,
            'score_cv' => 0,
        ]);

        // Nhar 6 : l'IA analyse le CV
        return $this->analyser($cv);
    }

    // Afficher le résultat de l'analyse d'un CV
    public function show(Cv $cv)
    {
        // Un étudiant ne peut voir que SES CV (403 = interdit, comme dans le TP3)
        if ($cv->user_id != auth()->id()) {
            abort(403);
        }

        $tests = $cv->tests()->orderBy('created_at', 'desc')->get();

        return view('cv.show', compact('cv', 'tests'));
    }

    // Envoyer le CV à Gemini (API) et enregistrer la réponse
    public function analyser(Cv $cv)
    {
        if ($cv->user_id != auth()->id()) {
            abort(403);
        }

        // 1) Lire le PDF et le transformer en texte base64 (format demandé par l'API)
        $pdf = base64_encode(Storage::get($cv->fichier));

        // 2) La consigne (le "prompt") envoyée à l'IA
        $poste = $cv->poste;
        $competences = implode(', ', $poste->competences);

        $consigne = "Tu es un recruteur. Analyse ce CV pour le poste : {$poste->titre}.
Compétences attendues pour ce poste : {$competences}.
Réponds UNIQUEMENT en JSON, en français, avec exactement ces clés :
{
  \"resume\": \"2 ou 3 phrases sur le profil\",
  \"competences_trouvees\": [\"compétences attendues présentes dans le CV\"],
  \"competences_manquantes\": [\"compétences attendues absentes du CV\"],
  \"points_forts\": [\"3 points forts maximum\"],
  \"conseils\": [\"3 conseils maximum pour améliorer le CV\"],
  \"score\": nombre entier entre 0 et 100
}";

        // 3) Appel de l'API (la fonction est dans Controller.php)
        $analyse = $this->appelerGemini([
            ['inline_data' => ['mime_type' => 'application/pdf', 'data' => $pdf]],
            ['text' => $consigne],
        ]);

        // Si on reçoit un texte, c'est un message d'erreur
        if (is_string($analyse)) {
            return redirect('/cv/' . $cv->id)->with('erreur', $analyse);
        }

        // 4) Enregistrer l'analyse et le score dans la table cvs
        $cv->analyse = $analyse;
        $cv->score_cv = max(0, min(100, (int) ($analyse['score'] ?? 0)));
        $cv->save();

        return redirect('/cv/' . $cv->id)->with('success', "Ton CV a été analysé par l'IA.");
    }
}

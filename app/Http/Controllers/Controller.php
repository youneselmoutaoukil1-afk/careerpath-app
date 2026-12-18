<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

abstract class Controller
{
    protected function appelerGemini(array $parts)
    {
        $cles = array_filter(array_map('trim', explode(',', (string) config('services.gemini.keys'))));
        $modele = config('services.gemini.model');

        if (count($cles) == 0) {
            return "aucune clé GEMINI_API_KEYS dans le fichier .env";
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modele}:generateContent";
        $erreur = '';

        foreach ($cles as $cle) {
            try {
                $reponse = Http::connectTimeout(8)
                    ->timeout(60)
                    ->withHeaders(['x-goog-api-key' => $cle])
                    ->post($url, [
                        'contents' => [['parts' => $parts]],
                        'generationConfig' => ['responseMimeType' => 'application/json'],
                    ]);
            } catch (\Exception $e) {
                $erreur = "pas de connexion internet vers Gemini";
                continue;
            }

            if ($reponse->status() == 429) {
                $erreur = 'limite de Gemini atteinte (code 429)';
                continue;
            }

            if (in_array($reponse->status(), [401, 403])) {
                $erreur = 'clé Gemini refusée (code ' . $reponse->status() . ')';
                continue;
            }

            if (in_array($reponse->status(), [500, 503])) {
                $erreur = 'Gemini est surchargé (code ' . $reponse->status() . ')';
                continue;
            }

            if ($reponse->failed()) {
                return "L'IA a répondu avec une erreur (code " . $reponse->status() . ') : '
                    . $reponse->json('error.message');
            }

            $texte = $reponse->json('candidates.0.content.parts.0.text');
            $donnees = json_decode($texte, true);

            if (! is_array($donnees)) {
                return "La réponse de l'IA n'est pas lisible. Réessaie.";
            }

            return $donnees;
        }

        return $erreur;
    }
}

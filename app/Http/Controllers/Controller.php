<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

abstract class Controller
{
    /**
     * Envoyer une demande à l'API Gemini (Google) et récupérer sa réponse en JSON.
     * Cette fonction est ici pour être utilisée par CvController ET TestController.
     *
     * Retourne un tableau PHP, ou un texte (string) qui explique l'erreur.
     */
    protected function appelerGemini(array $parts)
    {
        $cle = config('services.gemini.key');
        $modele = config('services.gemini.model');

        if (empty($cle)) {
            return "La clé GEMINI_API_KEY n'est pas dans le fichier .env.";
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modele}:generateContent";

        try {
            $reponse = Http::timeout(90)
                ->withHeaders(['x-goog-api-key' => $cle])
                ->post($url, [
                    'contents' => [['parts' => $parts]],
                    'generationConfig' => ['responseMimeType' => 'application/json'],
                ]);
        } catch (\Exception $e) {
            return "Impossible de contacter l'IA : " . $e->getMessage();
        }

        // Code HTTP (C4) : 200 = OK, 401 = clé refusée, 404 = modèle introuvable...
        if ($reponse->failed()) {
            return "L'IA a répondu avec une erreur (code " . $reponse->status() . ') : '
                . $reponse->json('error.message');
        }

        // Le texte de la réponse est un JSON : on le transforme en tableau PHP
        $texte = $reponse->json('candidates.0.content.parts.0.text');
        $donnees = json_decode($texte, true);

        if (! is_array($donnees)) {
            return "La réponse de l'IA n'est pas lisible. Réessaie.";
        }

        return $donnees;
    }
}

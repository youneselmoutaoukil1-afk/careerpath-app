<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'test_id', 'competence', 'enonce', 'choix',
        'bonne_reponse', 'explication', 'reponse_etudiant', 'affichee_a',
    ];

    protected $casts = [
        'choix' => 'array',
        'affichee_a' => 'datetime', // heure d'affichage (anti-triche)
    ];

    // Une question appartient à un test
    public function test()
    {
        return $this->belongsTo(Test::class);
    }
}

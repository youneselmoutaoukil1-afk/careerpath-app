<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['user_id', 'poste_id', 'fichier', 'analyse', 'score_cv'];

    protected $casts = ['analyse' => 'array'];

    // Un CV appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un CV est déposé pour un poste
    public function poste()
    {
        return $this->belongsTo(Poste::class);
    }

    // Un CV peut avoir plusieurs tests
    public function tests()
    {
        return $this->hasMany(Test::class);
    }
}

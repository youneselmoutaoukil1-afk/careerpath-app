<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['user_id', 'poste_id', 'fichier', 'analyse', 'score_cv'];

    protected $casts = ['analyse' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function poste()
    {
        return $this->belongsTo(Poste::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class);
    }
}
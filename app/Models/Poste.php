<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poste extends Model
{
    protected $fillable = ['titre', 'description', 'competences'];

    // "competences" est stocké en JSON : Laravel le transforme en tableau PHP
    protected $casts = ['competences' => 'array'];

    // Un poste possède plusieurs CV
    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }

    // Un poste possède plusieurs tests
    public function tests()
    {
        return $this->hasMany(Test::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanqueQuestion extends Model
{
    protected $table = 'banque_questions';

    protected $fillable = ['competence', 'enonce', 'choix', 'bonne_reponse', 'explication'];

    protected $casts = ['choix' => 'array'];
}

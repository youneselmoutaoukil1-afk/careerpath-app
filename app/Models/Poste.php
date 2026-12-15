<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poste extends Model
{
    protected $fillable = ['titre', 'description', 'competences'];

    protected $casts = ['competences' => 'array'];

    public function cvs()
    {
        return $this->hasMany(Cv::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class);
    }
}

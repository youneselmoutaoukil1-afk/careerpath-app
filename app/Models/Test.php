<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'user_id', 'cv_id', 'poste_id', 'training', 'statut',
        'note', 'score_test', 'score_global', 'recommandations',
    ];

    protected $casts = [
        'training' => 'boolean',
        'recommandations' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    public function poste()
    {
        return $this->belongsTo(Poste::class);
    }

    // Un test contient plusieurs questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}

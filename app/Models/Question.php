<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'demarche_id',
        'code',
        'libelle',
        'aide',
        'ordre',
    ];

    public function demarche()
    {
        return $this->belongsTo(Demarche::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('ordre');
    }

    public function regles()
    {
        return $this->hasMany(Regle::class, 'question_id');
    }
}

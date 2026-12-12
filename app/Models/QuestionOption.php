<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'question_id',
        'valeur',
        'libelle',
        'ordre',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}

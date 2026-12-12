<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationReponse extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'verification_id',
        'question_id',
        'option_id',
        'valeur',
    ];

    public function verification()
    {
        return $this->belongsTo(Verification::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function option()
    {
        return $this->belongsTo(QuestionOption::class);
    }
}

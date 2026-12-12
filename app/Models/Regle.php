<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regle extends Model
{
    use HasFactory;

    protected $fillable = [
        'piece_id',
        'question_id',
        'question_source_id',
        'operateur',
        'valeur',
        'groupe',
    ];

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function questionSource()
    {
        return $this->belongsTo(Question::class, 'question_source_id');
    }
}

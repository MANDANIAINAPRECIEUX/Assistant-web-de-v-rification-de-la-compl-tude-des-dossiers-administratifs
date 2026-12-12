<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verification extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'demarche_id',
        'token',
        'demandeur',
        'notes',
        'pieces_total',
        'pieces_conformes',
        'complet',
        'hidden_by_user',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'complet'        => 'boolean',
            'hidden_by_user' => 'boolean',
            'created_at'     => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function demarche()
    {
        return $this->belongsTo(Demarche::class);
    }

    public function reponses()
    {
        return $this->hasMany(VerificationReponse::class);
    }

    public function pieces()
    {
        return $this->belongsToMany(Piece::class, 'verification_pieces');
    }

    public function controles()
    {
        return $this->belongsToMany(Controle::class, 'verification_controles');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Piece extends Model
{
    use HasFactory;

    protected $fillable = [
        'demarche_id',
        'categorie_id',
        'code',
        'titre',
        'description',
        'facultative',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'facultative' => 'boolean',
        ];
    }

    public function demarche()
    {
        return $this->belongsTo(Demarche::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    public function controles()
    {
        return $this->hasMany(Controle::class)->orderBy('ordre');
    }

    public function regles()
    {
        return $this->hasMany(Regle::class, 'piece_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demarche extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'titre',
        'description_courte',
        'bureau',
        'icone',
        'source_label',
        'source_url',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('ordre');
    }

    public function pieces()
    {
        return $this->hasMany(Piece::class)->orderBy('ordre');
    }

    public function verifications()
    {
        return $this->hasMany(Verification::class);
    }
}

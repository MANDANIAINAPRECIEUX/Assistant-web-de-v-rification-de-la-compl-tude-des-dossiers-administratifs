<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Controle extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'piece_id',
        'libelle',
        'ordre',
    ];

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }
}

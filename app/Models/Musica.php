<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Musica extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'album',
        'ano_lancamento',
        'letra',
        'artista_id',
    ];

    // Cada música pertence a um artista
    public function artista()
    {
        return $this->belongsTo(Artista::class);
    }
}

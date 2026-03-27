<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spedizione extends Model
{
    use HasFactory;

    protected $table = 'spedizioni';

    protected $fillable = [
        'data',
        'tipo_id',
        'commessa_id',
        'cliente',
        'pedane_spedite',
        'pezzi_per_pedana',
        'note',
    ];

    // Relazione: Una spedizione riguarda un Tipo (Articolo)
    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    // Relazione: Una spedizione può riguardare una Commessa
    public function commessa()
    {
        return $this->belongsTo(Commessa::class);
    }
}

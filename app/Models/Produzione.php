<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produzione extends Model
{
    protected $table = 'produzioni';

    protected $fillable = [
        'data',
        'pezzi_prodotti',
        'ore_impiegate',
        'note',
        'user_id',
        'commessa_id',
        'tipo_id',
        'destinazione',
        'tipo_unita',
        'pezzi_per_pedana',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commessa()
    {
        return $this->belongsTo(Commessa::class);
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }
}

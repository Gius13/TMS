<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Magazzino extends Model
{
    protected $table = 'magazzino';

    protected $fillable = [
        'tipo_id',
        'quantita'
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }
}

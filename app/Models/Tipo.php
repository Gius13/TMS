<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo extends Model
{
    protected $table = 'tipi';

    protected $fillable = [
        'nome',
    ];

    public function commesse()
    {
        return $this->belongsToMany(Commessa::class, 'commessa_tipo')
            ->withPivot('quantita');
    }

    public function produzioni()
    {
        return $this->hasMany(Produzione::class);
    }
}

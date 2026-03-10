<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commessa extends Model
{
    protected $table = 'commesse';

    protected $fillable = [
        'codice',
        'descrizione',
        'quantita_totale',
        'stato',
        'data_inizio',
        'data_fine_prevista'
    ];

    protected $appends = ['totale_prodotto', 'percentuale'];

    /*
    |--------------------------------------------------------------------------
    | RELAZIONI
    |--------------------------------------------------------------------------
    */

    public function produzioni()
    {
        return $this->hasMany(Produzione::class);
    }

    public function tipi()
    {
        return $this->belongsToMany(Tipo::class, 'commessa_tipo')
            ->withPivot('quantita');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getTotaleProdottoAttribute()
    {
        if ($this->relationLoaded('produzioni')) {
            return $this->produzioni->sum('pezzi_prodotti');
        }

        return $this->produzioni()->sum('pezzi_prodotti');
    }

    public function getPercentualeAttribute()
    {
        if ($this->quantita_totale <= 0) {
            return 0;
        }

        return round(
            ($this->totale_prodotto / $this->quantita_totale) * 100,
            1
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUZIONE PER TIPO
    |--------------------------------------------------------------------------
    */

    public function produzionePerTipo($tipo_id)
    {
        return $this->produzioni()
            ->where('tipo_id', $tipo_id)
            ->sum('pezzi_prodotti');
    }
}

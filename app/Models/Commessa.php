<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commessa extends Model
{
    use HasFactory;

    protected $table = 'commesse';

    protected $fillable = [
        'codice',
        'descrizione',
        'stato',
    ];

    public function tipi()
    {
        return $this->belongsToMany(Tipo::class, 'commessa_tipo')
                    ->withPivot('quantita')
                    ->withTimestamps();
    }

    public function produzioni()
    {
        return $this->hasMany(Produzione::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FUNZIONI DI CALCOLO PER LA BARRA DI PROGRESSIONE
    |--------------------------------------------------------------------------
    */

    public function produzionePerTipo($tipo_id)
    {
        $sfusi = $this->produzioni()
            ->where('tipo_id', $tipo_id)
            ->where('tipo_unita', 'pezzo')
            ->sum('pezzi_prodotti');

        // LA MAGIA: ->where('pezzi_prodotti', '>', 0) ignora le pedane spedite!
        $pedane = $this->produzioni()
            ->where('tipo_id', $tipo_id)
            ->where('tipo_unita', 'pedana')
            ->where('pezzi_prodotti', '>', 0)
            ->selectRaw('SUM(pezzi_prodotti * pezzi_per_pedana) as totale')
            ->value('totale') ?? 0;

        return $sfusi + $pedane;
    }

    public function getTotaleProdottoAttribute()
    {
        $sfusi = $this->produzioni()
            ->where('tipo_unita', 'pezzo')
            ->sum('pezzi_prodotti');

        // LA MAGIA: Anche nel totale globale ignoriamo le pedane spedite
        $pedane = $this->produzioni()
            ->where('tipo_unita', 'pedana')
            ->where('pezzi_prodotti', '>', 0)
            ->selectRaw('SUM(pezzi_prodotti * pezzi_per_pedana) as totale')
            ->value('totale') ?? 0;

        return $sfusi + $pedane;
    }

    public function getQuantitaTotaleAttribute()
    {
        return $this->tipi->sum('pivot.quantita');
    }

    public function getPercentualeAttribute()
    {
        $richiesti = $this->quantita_totale;

        if ($richiesti == 0) {
            return 0;
        }

        $prodotti = $this->totale_prodotto;
        $perc = round(($prodotti / $richiesti) * 100);

        return $perc > 100 ? 100 : $perc;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Produzione;
use App\Models\Commessa;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $oggi = Carbon::today();

        // 1. STATISTICHE GENERALI DI OGGI (Solo produzioni positive)
        $produzioneOggi = Produzione::whereDate('data', $oggi)->where('pezzi_prodotti', '>', 0)->get();

        $totalePezzi = 0;
        foreach ($produzioneOggi as $p) {
            if ($p->tipo_unita == 'pedana') {
                $totalePezzi += ($p->pezzi_prodotti * $p->pezzi_per_pedana);
            } else {
                $totalePezzi += $p->pezzi_prodotti;
            }
        }

        $totalePedane = $produzioneOggi->where('tipo_unita', 'pedana')->sum('pezzi_prodotti');
        $totaleOre = $produzioneOggi->sum('ore_impiegate');
        $resaMedia = $totaleOre > 0 ? round($totalePezzi / $totaleOre, 2) : 0;

        // 2. RECAP PER ARTICOLO (Cosa abbiamo prodotto oggi?)
        $recapArticoli = $produzioneOggi->groupBy('tipo_id')->map(function ($group) {
            $volume = 0;
            foreach ($group as $p) {
                $volume += ($p->tipo_unita == 'pedana') ? ($p->pezzi_prodotti * $p->pezzi_per_pedana) : $p->pezzi_prodotti;
            }
            return [
                'nome' => $group->first()->tipo->nome ?? 'Sconosciuto',
                'pezzi' => $volume,
                'pedane' => $group->where('tipo_unita', 'pedana')->sum('pezzi_prodotti'),
                'ore' => $group->sum('ore_impiegate')
            ];
        });

        // 3. ULTIME ATTIVITÀ (Ultime 10 produzioni/spedizioni)
        $ultimeAttivita = Produzione::with(['tipo', 'commessa'])
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        // 4. STATO COMMESSE ATTIVE
        $commesseAttive = Commessa::where('stato', 'attiva')->with('tipi')->get();

        return view('dashboard', compact(
            'totalePezzi',
            'totalePedane',
            'totaleOre',
            'resaMedia',
            'recapArticoli',
            'ultimeAttivita',
            'commesseAttive'
        ));
    }
}

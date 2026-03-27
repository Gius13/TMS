<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Support\Facades\DB;

class MagazzinoController extends Controller
{
    public function index()
    {
        $magazzino = Tipo::all()->map(function($tipo) {

            // SFUSI STOCK LIBERO
            $sfusi_liberi = DB::table('produzioni')
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pezzo')
                ->whereNull('commessa_id')
                ->sum('pezzi_prodotti') ?? 0;

            // SFUSI IMPEGNATI (COMMESSE)
            $sfusi_impegnati = DB::table('produzioni')
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pezzo')
                ->whereNotNull('commessa_id')
                ->sum('pezzi_prodotti') ?? 0;

            // PEDANE STOCK LIBERO
            $pedane_libere = DB::table('produzioni')
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pedana')
                ->whereNull('commessa_id')
                ->sum('pezzi_prodotti') ?? 0;

            // PEDANE IMPEGNATE (COMMESSE)
            $pedane_impegnate = DB::table('produzioni')
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pedana')
                ->whereNotNull('commessa_id')
                ->sum('pezzi_prodotti') ?? 0;

            // VOLUME PEZZI IN TUTTE LE PEDANE
            $pezzi_in_pedane = DB::table('produzioni')
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pedana')
                ->sum(DB::raw('pezzi_prodotti * pezzi_per_pedana')) ?? 0;

            // GIACENZA TOTALE REALE
            $giacenza_totale = $sfusi_liberi + $sfusi_impegnati + $pezzi_in_pedane;

            return (object) [
                'nome'              => $tipo->nome,
                'sfusi_liberi'      => (int)$sfusi_liberi,
                'pedane_libere'     => (int)$pedane_libere,
                'sfusi_impegnati'   => (int)$sfusi_impegnati,
                'pedane_impegnate'  => (int)$pedane_impegnate,
                'pezzi_in_pedane'   => (int)$pezzi_in_pedane, // Nome sincronizzato con la vista
                'giacenza_totale'   => (int)$giacenza_totale
            ];
        });

        return view('magazzino.index', compact('magazzino'));
    }
}

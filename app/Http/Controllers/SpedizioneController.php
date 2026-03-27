<?php

namespace App\Http\Controllers;

use App\Models\Spedizione;
use App\Models\Produzione;
use App\Models\Commessa;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpedizioneController extends Controller
{
    public function index()
    {
        $spedizioni = Spedizione::with(['tipo', 'commessa'])
            ->orderBy('data', 'desc')->paginate(20);
        return view('spedizioni.index', compact('spedizioni'));
    }

    public function create()
    {
        $commesse = Commessa::orderBy('codice')->get();
        return view('spedizioni.create', compact('commesse'));
    }

    public function getTipi($commessa_id = null)
    {
        if ($commessa_id && $commessa_id != 'null') {
            return Commessa::find($commessa_id)->tipi;
        }
        return Tipo::orderBy('nome')->get();
    }

    public function getPedaneGruppi(Request $request)
    {
        $tipo_id = $request->tipo_id;
        $commessa_id = $request->commessa_id;

        $carichi = Produzione::where('tipo_id', $tipo_id)
            ->where('tipo_unita', 'pedana')
            ->where('pezzi_prodotti', '>', 0)
            ->when($commessa_id, fn($q) => $q->where('commessa_id', $commessa_id))
            ->get();

        $scarichi_note = Produzione::where('tipo_id', $tipo_id)
            ->where('tipo_unita', 'pedana')
            ->where('pezzi_prodotti', '<', 0)
            ->where('note', 'like', '%ID-ORIGINE:%')
            ->pluck('note')->toArray();

        $pedaneDisponibili = $carichi->filter(function($p) use ($scarichi_note) {
            foreach($scarichi_note as $nota) {
                if (preg_match("/ID-ORIGINE:{$p->id}$/", $nota)) return false;
            }
            return true;
        });

        return $pedaneDisponibili->groupBy(function($item) {
            return (int)$item->pezzi_per_pedana;
        })->map(function ($items, $key) {
            return [
                'pezzi' => $key,
                'disponibili' => $items->count()
            ];
        })->values();
    }

    public function store(Request $request)
    {
        $request->validate([
            'data' => 'required|date',
            'tipo_id' => 'required|exists:tipi,id',
            'cliente' => 'required|string',
            'gruppi' => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->gruppi as $pezzi => $quantitaDaSpedire) {
                if ($quantitaDaSpedire <= 0) continue;

                $rimanenti = $quantitaDaSpedire;
                $carichi = Produzione::where('tipo_id', $request->tipo_id)
                    ->where('tipo_unita', 'pedana')
                    ->where('pezzi_prodotti', '>', 0)
                    ->where('pezzi_per_pedana', $pezzi)
                    ->when($request->commessa_id, fn($q) => $q->where('commessa_id', $request->commessa_id))
                    ->orderBy('id', 'asc')
                    ->get();

                $scarichi_note = Produzione::where('tipo_unita', 'pedana')->where('pezzi_prodotti', '<', 0)->pluck('note')->toArray();

                $disponibili = $carichi->filter(function($p) use ($scarichi_note) {
                    foreach($scarichi_note as $nota) { if (preg_match("/ID-ORIGINE:{$p->id}$/", $nota)) return false; }
                    return true;
                })->take($rimanenti);

                foreach ($disponibili as $p) {
                    $spedizione = Spedizione::create([
                        'data' => $request->data,
                        'tipo_id' => $request->tipo_id,
                        'commessa_id' => $request->commessa_id,
                        'cliente' => $request->cliente,
                        'pedane_spedite' => 1,
                        'pezzi_per_pedana' => $pezzi,
                        'note' => $request->note
                    ]);

                    Produzione::create([
                        'data' => $request->data,
                        'user_id' => auth()->id(),
                        'tipo_id' => $request->tipo_id,
                        'commessa_id' => $p->commessa_id,
                        'tipo_unita' => 'pedana',
                        'pezzi_prodotti' => -1,
                        'pezzi_per_pedana' => $pezzi,
                        'destinazione' => $p->destinazione,
                        'ore_impiegate' => 0,
                        'note' => trim(($request->note ?? '') . " ID-ORIGINE:{$p->id}")
                    ]);
                }
            }
        });

        return redirect()->route('spedizioni.index')->with('success', 'Spedizione registrata correttamente.');
    }

    public function destroy($id)
    {
        $spedizione = Spedizione::findOrFail($id);
        DB::transaction(function () use ($spedizione) {
            Produzione::where('note', 'like', "%Spedizione #{$spedizione->id}%")
                      ->orWhere('note', 'like', "%ID-ORIGINE:%")->delete();
            $spedizione->delete();
        });
        return redirect()->route('spedizioni.index')->with('success', 'Spedizione annullata.');
    }
}

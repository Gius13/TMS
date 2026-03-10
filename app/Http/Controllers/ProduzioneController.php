<?php

namespace App\Http\Controllers;

use App\Models\Produzione;
use App\Models\Commessa;
use App\Models\User;
use App\Models\Magazzino;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduzioneController extends Controller
{
    public function index()
    {
        $produzioni = Produzione::with(['user', 'commessa', 'tipo'])
            ->latest()
            ->get();

        return view('produzioni.index', compact('produzioni'));
    }

    public function create()
    {
        $commesse = Commessa::with('tipi')
            ->where('stato', 'attiva')
            ->get();

        $operai = User::where('ruolo', 'operaio')->get();

        return view('produzioni.create', compact('commesse','operai'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|date',
            'pezzi_prodotti' => 'required|integer|min:1',
            'ore_impiegate' => 'required|integer|min:1',
            'commessa_id' => 'nullable|exists:commesse,id',
            'tipo_id' => 'required|exists:tipi,id',
            'user_id' => 'required|exists:users,id',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            $pezziInseriti = $validated['pezzi_prodotti'];

            /*
            |--------------------------------------------------------------------------
            | PRODUZIONE DIRETTA IN MAGAZZINO
            |--------------------------------------------------------------------------
            */

            if (!$validated['commessa_id']) {

                Produzione::create([
                    'data' => $validated['data'],
                    'pezzi_prodotti' => $pezziInseriti,
                    'ore_impiegate' => $validated['ore_impiegate'],
                    'note' => $validated['note'] ?? 'Produzione magazzino',
                    'user_id' => $validated['user_id'],
                    'commessa_id' => null,
                    'tipo_id' => $validated['tipo_id'],
                ]);

                $this->aggiungiMagazzino($validated['tipo_id'], $pezziInseriti);

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | PRODUZIONE SU COMMESSA
            |--------------------------------------------------------------------------
            */

            $commessa = Commessa::findOrFail($validated['commessa_id']);

            $totaleAttuale = Produzione::where('commessa_id', $commessa->id)
                ->sum('pezzi_prodotti');

            $restanti = $commessa->quantita_totale - $totaleAttuale;

            /*
            |--------------------------------------------------------------------------
            | CASO 1 - produzione entro il limite
            |--------------------------------------------------------------------------
            */

            if ($pezziInseriti <= $restanti) {

                Produzione::create([
                    'data' => $validated['data'],
                    'pezzi_prodotti' => $pezziInseriti,
                    'ore_impiegate' => $validated['ore_impiegate'],
                    'note' => $validated['note'] ?? null,
                    'user_id' => $validated['user_id'],
                    'commessa_id' => $validated['commessa_id'],
                    'tipo_id' => $validated['tipo_id'],
                ]);

                if ($pezziInseriti == $restanti) {
                    $commessa->update([
                        'stato' => 'completata'
                    ]);
                }

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | CASO 2 - produzione supera la commessa
            |--------------------------------------------------------------------------
            */

            if ($restanti > 0) {

                Produzione::create([
                    'data' => $validated['data'],
                    'pezzi_prodotti' => $restanti,
                    'ore_impiegate' => $validated['ore_impiegate'],
                    'note' => $validated['note'] ?? null,
                    'user_id' => $validated['user_id'],
                    'commessa_id' => $validated['commessa_id'],
                    'tipo_id' => $validated['tipo_id'],
                ]);

                $commessa->update([
                    'stato' => 'completata'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | ECCEDENZA → MAGAZZINO
            |--------------------------------------------------------------------------
            */

            $eccedenza = $pezziInseriti - max($restanti,0);

            if ($eccedenza > 0) {

                Produzione::create([
                    'data' => $validated['data'],
                    'pezzi_prodotti' => $eccedenza,
                    'ore_impiegate' => 0,
                    'note' => 'Produzione extra per magazzino',
                    'user_id' => $validated['user_id'],
                    'commessa_id' => null,
                    'tipo_id' => $validated['tipo_id'],
                ]);

                $this->aggiungiMagazzino($validated['tipo_id'], $eccedenza);

            }

        });

        return redirect()
            ->back()
            ->with('success', 'Produzione registrata correttamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | AGGIORNA MAGAZZINO
    |--------------------------------------------------------------------------
    */

    private function aggiungiMagazzino($tipo_id, $quantita)
    {
        $magazzino = Magazzino::firstOrCreate([
            'tipo_id' => $tipo_id
        ]);

        $magazzino->increment('quantita', $quantita);
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX - Tipi della commessa
    |--------------------------------------------------------------------------
    */

    public function getTipi($id)
    {
        $commessa = Commessa::with('tipi')->findOrFail($id);

        return response()->json(
            $commessa->tipi->map(function ($tipo) {
                return [
                    'id' => $tipo->id,
                    'nome' => $tipo->nome
                ];
            })
        );
    }

    /*
|--------------------------------------------------------------------------
| ELIMINA PRODUZIONE
|--------------------------------------------------------------------------
*/

public function destroy($id)
{
    DB::transaction(function () use ($id) {

        $produzione = Produzione::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Se era produzione per magazzino → togli dal magazzino
        |--------------------------------------------------------------------------
        */

        if ($produzione->commessa_id === null) {

            $magazzino = Magazzino::where('tipo_id', $produzione->tipo_id)->first();

            if ($magazzino) {
                $magazzino->decrement('quantita', $produzione->pezzi_prodotti);
            }

        }

        /*
        |--------------------------------------------------------------------------
        | Se era produzione su commessa riapri la commessa se necessario
        |--------------------------------------------------------------------------
        */

        if ($produzione->commessa_id) {

            $commessa = Commessa::find($produzione->commessa_id);

            if ($commessa && $commessa->stato === 'completata') {

                $totale = Produzione::where('commessa_id', $commessa->id)
                    ->where('id', '!=', $produzione->id)
                    ->sum('pezzi_prodotti');

                if ($totale < $commessa->quantita_totale) {
                    $commessa->update([
                        'stato' => 'attiva'
                    ]);
                }

            }

        }

        $produzione->delete();

    });

    return redirect()
        ->back()
        ->with('success', 'Produzione eliminata correttamente.');
}
}

<?php

namespace App\Http\Controllers;

use App\Models\Commessa;
use App\Models\Tipo;
use Illuminate\Http\Request;

class CommessaController extends Controller
{

    public function index(Request $request)
    {
        $stato = $request->get('stato', 'tutte');

        $query = Commessa::with('tipi');

        if ($stato === 'attiva') {
            $query->where('stato', 'attiva');
        }

        if ($stato === 'completata') {
            $query->where('stato', 'completata');
        }

        $commesse = $query->get();

        return view('commesse.index', compact('commesse', 'stato'));
    }


    public function create()
    {
        $tipi = Tipo::all();

        return view('commesse.create', compact('tipi'));
    }


    public function store(Request $request)
    {

        $validated = $request->validate([
            'codice' => 'required|string|max:50|unique:commesse,codice',
            'descrizione' => 'nullable|string|max:255',
            'data_inizio' => 'required|date',
            'data_fine_prevista' => 'required|date',
            'tipi' => 'nullable|array',
            'quantita_tipo' => 'nullable|array',
            'nuovi_tipi' => 'nullable|array',
            'quantita_nuovi_tipi' => 'nullable|array'
        ]);


        $quantitaTipi = $request->input('quantita_tipo', []);
        $quantitaNuoviTipi = $request->input('quantita_nuovi_tipi', []);


        $quantitaTotale = array_sum($quantitaTipi) + array_sum($quantitaNuoviTipi);


        $commessa = Commessa::create([
            'codice' => $validated['codice'],
            'descrizione' => $validated['descrizione'] ?? null,
            'quantita_totale' => $quantitaTotale,
            'stato' => 'attiva',
            'data_inizio' => $validated['data_inizio'],
            'data_fine_prevista' => $validated['data_fine_prevista'],
        ]);


        $tipiIds = $validated['tipi'] ?? [];


        if (!empty($request->nuovi_tipi)) {

            foreach ($request->nuovi_tipi as $index => $nome) {

                $nome = trim($nome);

                if ($nome !== '') {

                    $tipo = Tipo::firstOrCreate([
                        'nome' => $nome
                    ]);

                    $tipiIds[] = $tipo->id;

                    $quantitaTipi[$tipo->id] = $quantitaNuoviTipi[$index] ?? 0;
                }
            }
        }


        $tipiIds = Tipo::whereIn('id', $tipiIds)->pluck('id')->toArray();


        $pivotData = [];

        foreach ($tipiIds as $tipoId) {

            $pivotData[$tipoId] = [
                'quantita' => $quantitaTipi[$tipoId] ?? 0
            ];
        }


        $commessa->tipi()->sync($pivotData);


        return redirect()
            ->route('commesse.index')
            ->with('success', 'Commessa creata correttamente.');
    }


    public function chiudi($id)
    {
        $commessa = Commessa::findOrFail($id);

        $commessa->stato = 'completata';
        $commessa->save();

        return redirect()
            ->route('commesse.index')
            ->with('success', 'Commessa chiusa correttamente.');
    }


    public function riapri($id)
    {
        $commessa = Commessa::findOrFail($id);

        $commessa->stato = 'attiva';
        $commessa->save();

        return redirect()
            ->route('commesse.index')
            ->with('success', 'Commessa riaperta.');
    }


    public function destroy($id)
    {
        $commessa = Commessa::findOrFail($id);

        $commessa->delete();

        return redirect()
            ->route('commesse.index')
            ->with('success', 'Commessa eliminata correttamente.');
    }

}

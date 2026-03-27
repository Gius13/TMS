<?php

namespace App\Http\Controllers;

use App\Models\Commessa;
use App\Models\Tipo;
use Illuminate\Http\Request;

class CommessaController extends Controller
{
    public function index()
    {
        $commesse = Commessa::with('tipi')->orderBy('created_at', 'desc')->paginate(20);
        return view('commesse.index', compact('commesse'));
    }

    public function create()
    {
        $tipi = Tipo::orderBy('nome')->get();
        return view('commesse.create', compact('tipi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codice' => 'required|string|max:255|unique:commesse,codice',
            'descrizione' => 'required|string|max:255', // <-- Corretto in descrizione
            'quantita' => 'array',
            'quantita.*' => 'nullable|integer|min:0'
        ]);

        $commessa = Commessa::create([
            'codice' => $request->codice,
            'descrizione' => $request->descrizione, // <-- Corretto in descrizione
            'stato' => 'attiva'
        ]);

        $syncData = [];
        if ($request->has('quantita')) {
            foreach ($request->quantita as $tipo_id => $qta) {
                if (!is_null($qta) && $qta > 0) {
                    $syncData[$tipo_id] = ['quantita' => $qta];
                }
            }
        }
        $commessa->tipi()->sync($syncData);

        return redirect()->route('commesse.index')->with('success', 'Commessa creata con successo.');
    }

    public function edit(Commessa $commessa)
    {
        $tipi = Tipo::orderBy('nome')->get();
        $commessa->load('tipi');

        return view('commesse.edit', compact('commessa', 'tipi'));
    }

    public function update(Request $request, Commessa $commessa)
    {
        $request->validate([
            'codice' => 'required|string|max:255|unique:commesse,codice,' . $commessa->id,
            'descrizione' => 'required|string|max:255', // <-- Corretto in descrizione
            'quantita' => 'array',
            'quantita.*' => 'nullable|integer|min:0'
        ]);

        $commessa->update([
            'codice' => $request->codice,
            'descrizione' => $request->descrizione, // <-- Corretto in descrizione
        ]);

        $syncData = [];
        if ($request->has('quantita')) {
            foreach ($request->quantita as $tipo_id => $qta) {
                if (!is_null($qta) && $qta > 0) {
                    $syncData[$tipo_id] = ['quantita' => $qta];
                }
            }
        }

        $commessa->tipi()->sync($syncData);

        return redirect()->route('commesse.index')->with('success', 'Commessa aggiornata con successo.');
    }

    public function destroy(Commessa $commessa)
    {
        $commessa->delete();
        return redirect()->route('commesse.index')->with('success', 'Commessa eliminata.');
    }

    public function chiudi(Commessa $commessa)
    {
        $commessa->update(['stato' => 'completata']);
        return redirect()->route('commesse.index')->with('success', 'Commessa chiusa manualmente.');
    }

    public function riapri(Commessa $commessa)
    {
        $commessa->update(['stato' => 'attiva']);
        return redirect()->route('commesse.index')->with('success', 'Commessa riaperta.');
    }
}

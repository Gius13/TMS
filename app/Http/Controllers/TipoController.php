<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;

class TipoController extends Controller
{
    public function index(Request $request)
    {
        $tipi = Tipo::orderBy('nome')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($tipi);
        }

        return view('tipi.index', compact('tipi'));
    }

    public function create()
    {
        return view('tipi.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255|unique:tipi,nome']);
        Tipo::create(['nome' => $request->nome]);
        return redirect()->route('tipi.index')->with('success', 'Tipo creato');
    }

    public function edit(Tipo $tipo)
    {
        return view('tipi.edit', compact('tipo'));
    }

    public function update(Request $request, Tipo $tipo)
    {
        $request->validate(['nome' => 'required|string|max:255|unique:tipi,nome,' . $tipo->id]);
        $tipo->update(['nome' => $request->nome]);
        return redirect()->route('tipi.index')->with('success', 'Tipo aggiornato');
    }

    public function destroy(Tipo $tipo)
    {
        $tipo->delete();
        return redirect()->route('tipi.index')->with('success', 'Tipo eliminato');
    }
}

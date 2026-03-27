<?php

namespace App\Http\Controllers;

use App\Models\Produzione;
use App\Models\Commessa;
use App\Models\Tipo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; 

class ProduzioneController extends Controller
{
    /**
     * Elenco produzioni con filtri
     */
    public function index(Request $request)
    {
        $commessa_id = $request->get('commessa_id');
        $destinazione = $request->get('destinazione');

        $query = Produzione::with(['tipo', 'commessa', 'user'])
            ->orderBy('data', 'desc')
            ->orderBy('id', 'desc');

        if ($destinazione) $query->where('destinazione', $destinazione);
        if ($commessa_id) $query->where('commessa_id', $commessa_id);

        $produzioni = $query->paginate(20)->withQueryString();
        $commesse = Commessa::orderBy('codice', 'desc')->get();

        return view('produzioni.index', compact('produzioni', 'commesse'));
    }

    public function create()
    {
        $commesse = Commessa::where('stato', 'attiva')->get();
        $operai = User::orderBy('name')->get();

        return view('produzioni.create', compact('commesse', 'operai'));
    }

    /**
     * Salvataggio con BLOCCO se i pezzi sfusi mancano
     */
    public function store(Request $request)
    {
        $request->validate([
            'data'                  => 'required|date',
            'tipo_id'               => 'required|exists:tipi,id',
            'user_id'               => 'required|exists:users,id',
            'tipo_unita'            => 'required|in:pezzo,pedana',
            'pezzi_prodotti'        => 'required|integer|min:1',
            'pezzi_per_pedana'      => 'required_if:tipo_unita,pedana|nullable|integer|min:1',
            'destinazione'          => 'required|in:commessa,magazzino',
            'commessa_id'           => 'required_if:destinazione,commessa|nullable|exists:commesse,id',
            'ore_impiegate'         => 'required|numeric|min:0',
            'operatori_selezionati' => 'nullable|array'
        ]);

        $pedanaCreata = null;

        try {
            DB::transaction(function () use ($request, &$pedanaCreata) {
                $idCommessa = ($request->destinazione == 'commessa') ? $request->commessa_id : null;
                
                $volumeRichiesto = ($request->tipo_unita == 'pedana')
                    ? ($request->pezzi_prodotti * $request->pezzi_per_pedana)
                    : $request->pezzi_prodotti;

                // --- BLOCCO DI SICUREZZA PER PEDANE ---
                if ($request->tipo_unita == 'pedana') {
                    $saldoSfuso = Produzione::where('tipo_id', $request->tipo_id)
                        ->where('commessa_id', $idCommessa)
                        ->where('tipo_unita', 'pezzo')
                        ->sum('pezzi_prodotti');

                    if ($saldoSfuso <= 0) {
                        throw new \Exception("Errore: Magazzino vuoto! Non ci sono pezzi sfusi da imballare.");
                    }

                    if ($volumeRichiesto > $saldoSfuso) {
                        throw new \Exception("Errore: Pezzi insufficienti! Disponibili: $saldoSfuso, Richiesti: $volumeRichiesto.");
                    }
                }

                if ($request->tipo_unita == 'pezzo') {
                    // Logica SFUSO (Caricamento pezzi in magazzino)
                    $quotaCommessa = $volumeRichiesto;
                    $quotaEccedenza = 0;

                    if ($idCommessa) {
                        $richiesto = DB::table('commessa_tipo')->where('commessa_id', $idCommessa)->where('tipo_id', $request->tipo_id)->value('quantita') ?? 0;
                        $giaCaricato = Produzione::where('commessa_id', $idCommessa)->where('tipo_id', $request->tipo_id)->where('tipo_unita', 'pezzo')->where('pezzi_prodotti', '>', 0)->sum('pezzi_prodotti');
                        $mancanti = max(0, $richiesto - $giaCaricato);

                        if ($volumeRichiesto > $mancanti) {
                            $quotaCommessa = $mancanti;
                            $quotaEccedenza = $volumeRichiesto - $mancanti;
                        }
                    }

                    if ($quotaCommessa > 0) {
                        Produzione::create([
                            'data' => $request->data, 'user_id' => $request->user_id, 'tipo_id' => $request->tipo_id,
                            'commessa_id' => $idCommessa, 'destinazione' => $idCommessa ? 'commessa' : 'magazzino',
                            'tipo_unita' => 'pezzo', 'pezzi_prodotti' => $quotaCommessa, 'ore_impiegate' => $request->ore_impiegate, 'note' => $request->note,
                        ]);
                    }

                    if ($quotaEccedenza > 0) {
                        Produzione::create([
                            'data' => $request->data, 'user_id' => $request->user_id, 'tipo_id' => $request->tipo_id,
                            'commessa_id' => null, 'destinazione' => 'magazzino', 'tipo_unita' => 'pezzo',
                            'pezzi_prodotti' => $quotaEccedenza, 'ore_impiegate' => 0, 'note' => "Eccedenza commessa #" . $idCommessa,
                        ]);
                    }
                } else {
                    // Logica PEDANA: Crea e scarica sfuso
                    $pedanaCreata = Produzione::create([
                        'data' => $request->data, 'user_id' => $request->user_id, 'tipo_id' => $request->tipo_id,
                        'commessa_id' => $idCommessa, 'destinazione' => $request->destinazione,
                        'tipo_unita' => 'pedana', 'pezzi_prodotti' => $request->pezzi_prodotti, 'pezzi_per_pedana' => $request->pezzi_per_pedana,
                        'ore_impiegate' => $request->ore_impiegate, 'note' => $request->note,
                    ]);

                    Produzione::create([
                        'data' => $request->data, 'user_id' => $request->user_id, 'tipo_id' => $request->tipo_id,
                        'commessa_id' => $idCommessa, 'destinazione' => $request->destinazione,
                        'tipo_unita' => 'pezzo', 'pezzi_prodotti' => -$volumeRichiesto, 'ore_impiegate' => 0, 'note' => "Trasformazione in pedana",
                    ]);
                }

                if ($idCommessa) $this->verificaEChiudiCommessa($idCommessa);
            });
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        if ($pedanaCreata) {
            return redirect()->route('produzioni.stampa', ['id' => $pedanaCreata->id, 'operatori' => $request->input('operatori_selezionati')]);
        }
        return redirect()->route(auth()->user()->isAdmin() ? 'produzioni.index' : 'produzioni.create')->with('success', 'Produzione registrata correttamente.');
    }

    /**
     * API Tipi: Restituisce il saldo reale per evitare il NaN nel frontend
     */
    public function getTipi($id = null)
    {
        if ($id) {
            $commessa = Commessa::with('tipi')->find($id);
            $tipi = $commessa ? $commessa->tipi : collect();
        } else {
            $tipi = Tipo::all();
        }

        $res = $tipi->map(function($t) use ($id) {
            $saldo = Produzione::where('tipo_id', $t->id)
                ->when($id, fn($q) => $q->where('commessa_id', $id))
                ->where('tipo_unita', 'pezzo')
                ->sum('pezzi_prodotti');

            return [
                'id'    => $t->id,
                'nome'  => $t->nome,
                'saldo' => (float)$saldo // Trasformazione forzata in numero per JS
            ];
        });

        return response()->json($res);
    }

    private function verificaEChiudiCommessa($commessaId)
    {
        $commessa = Commessa::with('tipi')->find($commessaId);
        $tuttoInPedana = true;
        foreach ($commessa->tipi as $tipo) {
            $pezziSuPedana = Produzione::where('commessa_id', $commessa->id)
                ->where('tipo_id', $tipo->id)
                ->where('tipo_unita', 'pedana')
                ->where('pezzi_prodotti', '>', 0)
                ->selectRaw('SUM(pezzi_prodotti * pezzi_per_pedana) as totale')
                ->value('totale') ?? 0;

            if ($pezziSuPedana < $tipo->pivot->quantita) {
                $tuttoInPedana = false;
                break;
            }
        }
        if ($tuttoInPedana) {
            $commessa->update(['stato' => 'completata']);
        }
    }

    public function edit($id)
    {
        $produzione = Produzione::findOrFail($id);
        $operai = User::orderBy('name')->get();
        return view('produzioni.edit', compact('produzione', 'operai'));
    }

    public function update(Request $request, $id)
    {
        $produzione = Produzione::findOrFail($id);
        $request->validate(['data' => 'required|date', 'user_id' => 'required|exists:users,id', 'ore_impiegate' => 'required|numeric|min:0']);
        $produzione->update($request->only(['data', 'user_id', 'ore_impiegate', 'note']));
        return redirect()->route('produzioni.index')->with('success', 'Aggiornato.');
    }

    public function destroy($id)
    {
        Produzione::findOrFail($id)->delete();
        return redirect()->route('produzioni.index')->with('success', 'Eliminato.');
    }

    public function stampaEtichetta(Request $request, $id)
    {
        $pedana = Produzione::with(['tipo', 'user', 'commessa'])->findOrFail($id);
        if ($pedana->tipo_unita !== 'pedana') return redirect()->route('produzioni.index');

        $imballatore = $pedana->user->matricola ?? $pedana->user->id;
        if ($request->has('operatori')) {
            $operatoriFinali = User::whereIn('id', $request->operatori)->get()->map(fn($u) => $u->matricola ?? $u->id)->toArray();
            if (!in_array($imballatore, $operatoriFinali)) array_unshift($operatoriFinali, $imballatore);
        } else {
            $altri = [];
            if ($pedana->commessa_id) {
                $altri = Produzione::where('commessa_id', $pedana->commessa_id)->where('tipo_id', $pedana->tipo_id)->where('tipo_unita', 'pezzo')->where('pezzi_prodotti', '>', 0)->with('user')->get()->map(fn($p) => $p->user->matricola ?? $p->user->id)->filter()->unique()->reject(fn($v) => $v == $imballatore)->toArray();
            }
            $operatoriFinali = array_merge([$imballatore], $altri);
        }
        return view('produzioni.stampa', compact('pedana', 'operatoriFinali'));
    }

    public function downloadPdf(Request $request)
    {
        $produzioni = Produzione::with(['tipo', 'commessa', 'user'])->orderBy('data', 'desc')->get();
        $totalePezzi = 0;
        foreach($produzioni as $p) {
            $totalePezzi += ($p->tipo_unita == 'pedana') ? ($p->pezzi_prodotti * $p->pezzi_per_pedana) : $p->pezzi_prodotti;
        }
        $pdf = Pdf::loadView('produzioni.pdf', ['produzioni' => $produzioni, 'totalePezzi' => $totalePezzi, 'titolo' => 'Report']);
        return $pdf->download('report.pdf');
    }
}
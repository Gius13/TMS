@extends('layouts.app')

@section('content')
<div class="py-6 max-w-4xl mx-auto px-4">
    <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">
        <h2 class="text-xl font-bold mb-6 flex items-center">
            <span class="bg-blue-600 p-2 rounded mr-3">📦</span> Nuova Spedizione
        </h2>

        <form method="POST" action="{{ route('spedizioni.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Data Spedizione</label>
                    <input type="date" name="data" value="{{ date('Y-m-d') }}" class="w-full bg-gray-800 border-gray-700 rounded text-white focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Cliente Destinatario</label>
                    <input type="text" name="cliente" required class="w-full bg-gray-800 border-gray-700 rounded text-white focus:ring-blue-500" placeholder="Inserisci il nome del cliente">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Filtra per Commessa</label>
                    <select id="commessa_id" name="commessa_id" class="w-full bg-gray-800 border-gray-700 rounded text-white focus:ring-blue-500">
                        <option value="">-- Giacenza Libera --</option>
                        @foreach($commesse as $c)
                            <option value="{{ $c->id }}">{{ $c->codice }} - {{ $c->descrizione }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Seleziona Articolo</label>
                    <select id="tipo_id" name="tipo_id" required class="w-full bg-gray-800 border-gray-700 rounded text-white focus:ring-blue-500">
                        <option value="">-- Seleziona prima una commessa --</option>
                    </select>
                </div>
            </div>

            <div class="mb-6 p-4 bg-gray-800/40 border border-gray-700 rounded-xl">
                <label class="block text-xs uppercase text-gray-500 font-black mb-4 tracking-widest">Pedane Disponibili in Magazzino</label>
                <div id="container_gruppi" class="space-y-3">
                    <p class="text-gray-500 italic text-sm text-center py-4">Seleziona un articolo per vedere la disponibilità reale...</p>
                </div>
                <div id="footer_totale" class="mt-6 pt-4 border-t border-gray-700 flex justify-between items-center hidden">
                    <span class="text-gray-400 text-sm italic">Verifica i pezzi prima di confermare</span>
                    <div class="text-right font-black text-xl text-blue-400">
                        TOTALE: <span id="pezzi_totali_label">0</span> <span class="text-xs text-blue-300">pz</span>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-400 mb-1">Note / DDT / Vettore</label>
                <textarea name="note" class="w-full bg-gray-800 border-gray-700 rounded text-white focus:ring-blue-500" rows="2" placeholder="Informazioni aggiuntive sulla spedizione..."></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-lg shadow-xl transition-all active:scale-95">
                REGISTRA SPEDIZIONE
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const commessaSel = document.getElementById('commessa_id');
    const tipoSel = document.getElementById('tipo_id');
    const container = document.getElementById('container_gruppi');
    const footerTotale = document.getElementById('footer_totale');
    const pezziTotaliLabel = document.getElementById('pezzi_totali_label');

    async function caricaTipi() {
        const val = commessaSel.value || 'null';
        const res = await fetch(`/api/get-tipi/${val}`);
        const tipi = await res.json();

        tipoSel.innerHTML = '<option value="">-- Seleziona Articolo --</option>';
        tipi.forEach(t => {
            tipoSel.innerHTML += `<option value="${t.id}">${t.nome}</option>`;
        });

        container.innerHTML = '<p class="text-gray-500 italic text-sm text-center py-4">Seleziona un articolo...</p>';
        footerTotale.classList.add('hidden');
    }

    async function caricaGruppi() {
        if(!tipoSel.value) return;
        container.innerHTML = '<div class="text-center py-6"><div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-blue-500"></div><p class="mt-2 text-gray-500 text-xs">Lettura stock...</p></div>';

        const res = await fetch(`/api/get-pedane-gruppi?tipo_id=${tipoSel.value}&commessa_id=${commessaSel.value}`);
        const gruppi = await res.json();

        if(gruppi.length === 0) {
            container.innerHTML = '<div class="bg-red-900/20 border border-red-700 text-red-400 p-4 rounded text-center">⚠️ Nessuna pedana fisica disponibile per questo articolo.</div>';
            footerTotale.classList.add('hidden');
            return;
        }

        container.innerHTML = '';
        footerTotale.classList.remove('hidden');

        gruppi.forEach(g => {
            const row = document.createElement('div');
            row.className = "flex items-center justify-between p-4 bg-gray-800 border border-gray-700 rounded-lg shadow-sm hover:border-gray-500 transition-colors";
            row.innerHTML = `
                <div>
                    <div class="text-2xl font-black text-blue-400">${parseInt(g.pezzi).toLocaleString()}</div>
                    <div class="text-xs text-gray-500 uppercase font-bold tracking-tighter">Pezzi per pedana</div>
                    <div class="text-sm text-gray-300 mt-1">Disponibili in magazzino: <span class="text-green-400 font-bold">${g.disponibili}</span></div>
                </div>
                <div class="text-right">
                    <label class="block text-[10px] uppercase text-gray-500 font-black mb-1">Da Spedire</label>
                    <input type="number" name="gruppi[${g.pezzi}]" value="0" min="0" max="${g.disponibili}"
                           data-pezzi="${g.pezzi}"
                           class="input-gruppo w-24 bg-gray-900 border-gray-600 rounded-lg text-center font-black text-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>
            `;
            container.appendChild(row);
        });

        document.querySelectorAll('.input-gruppo').forEach(input => {
            input.addEventListener('input', calcolaTotalePezzi);
        });
        calcolaTotalePezzi();
    }

    function calcolaTotalePezzi() {
        let totale = 0;
        document.querySelectorAll('.input-gruppo').forEach(input => {
            const qta = parseInt(input.value) || 0;
            const pz = parseInt(input.dataset.pezzi) || 0;
            totale += (qta * pz);
        });
        pezziTotaliLabel.innerText = totale.toLocaleString();
    }

    commessaSel.addEventListener('change', caricaTipi);
    tipoSel.addEventListener('change', caricaGruppi);

    caricaTipi();
});
</script>
@endsection

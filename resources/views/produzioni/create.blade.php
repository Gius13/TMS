@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4">
    <div class="bg-gray-800 shadow rounded-lg p-6">
        <h2 class="text-xl font-bold text-white mb-6">Nuova Produzione</h2>

        {{-- Visualizzazione Errori (es. pezzi insufficienti) --}}
        @if(session('error'))
            <div class="bg-red-600 text-white p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('produzioni.store') }}" method="POST" id="prodForm">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-6 text-white">
                {{-- DESTINAZIONE --}}
                <div>
                    <label class="block text-gray-400 text-sm mb-2 font-semibold">Destinazione</label>
                    <div class="flex gap-4 p-2 bg-gray-900 rounded border border-gray-700">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="destinazione" value="commessa" checked id="dest_commessa"> Commessa
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="destinazione" value="magazzino" id="dest_magazzino"> Magazzino
                        </label>
                    </div>
                </div>

                {{-- UNITA --}}
                <div>
                    <label class="block text-gray-400 text-sm mb-2 font-semibold">Unità di Misura</label>
                    <div class="flex gap-4 p-2 bg-gray-900 rounded border border-gray-700">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tipo_unita" value="pezzo" checked id="unita_pezzo"> Pezzi Sfusi
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tipo_unita" value="pedana" id="unita_pedana"> Pedana
                        </label>
                    </div>
                </div>
            </div>

            {{-- DATA E OPERATORE --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-300 mb-1">Data</label>
                    <input type="date" name="data" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" value="{{ date('Y-m-d') }}" required>
                </div>

                @if(auth()->user()->isAdmin())
                <div>
                    <label class="block text-gray-300 mb-1">Operatore Responsabile</label>
                    <select name="user_id" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" required>
                        @foreach($operai as $op)
                            <option value="{{ $op->id }}" {{ auth()->id() == $op->id ? 'selected' : '' }}>
                                {{ $op->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @else
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                @endif
            </div>

            {{-- CAMPO COMMESSA (Scompare se destinazione = Magazzino) --}}
            <div class="mb-4" id="commessaField">
                <label class="block text-gray-300 mb-1 font-bold">Selezione Commessa</label>
                <select name="commessa_id" id="commessaSelect" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2 border">
                    <option value="">-- Seleziona Commessa --</option>
                    @foreach($commesse as $c)
                        <option value="{{ $c->id }}">{{ $c->codice }} - {{ $c->descrizione }}</option>
                    @endforeach
                </select>
            </div>

            {{-- TIPO ARTICOLO CON SALDO DISPONIBILE --}}
            <div class="mb-4">
                <label class="block text-gray-300 mb-1">Tipo Articolo</label>
                <select name="tipo_id" id="tipoSelect" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" required>
                    <option value="">Caricamento...</option>
                </select>
                <div id="infoSaldo" class="text-yellow-500 text-sm mt-1 font-bold hidden"></div>
            </div>

            {{-- SELEZIONE OPERATORI EXTRA (Grid con Checkbox) --}}
            <div class="mb-4 hidden" id="fieldOperatoriExtra">
                <label class="block text-gray-300 mb-1 font-bold">Operatori per Etichetta</label>
                <div class="grid grid-cols-2 gap-2 p-3 bg-gray-900 rounded border border-gray-700 max-h-48 overflow-y-auto">
                    @foreach($operai as $op)
                        <label class="flex items-center space-x-2 text-gray-300 cursor-pointer p-1 hover:bg-gray-800 rounded transition">
                            <input type="checkbox" name="operatori_selezionati[]" value="{{ $op->id }}" class="rounded bg-gray-800 border-gray-700 text-blue-600">
                            <span class="text-sm">{{ $op->name }} {{ $op->matricola ? "({$op->matricola})" : '' }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-1 italic">Spunta chi deve apparire sull'etichetta oltre al responsabile.</p>
            </div>

            {{-- QUANTITA E ORE --}}
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label id="labelPezzi" class="block text-gray-300 mb-1">Q.tà Pezzi</label>
                    <input type="number" id="inputPezzi" name="pezzi_prodotti" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" min="1" required>
                </div>
                <div id="fieldPezziPerPedana" class="hidden">
                    <label class="block text-gray-300 mb-1">Pezzi / Pedana</label>
                    <input type="number" id="inputPezziPerPedana" name="pezzi_per_pedana" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" min="1">
                </div>
                <div>
                    <label class="block text-gray-300 mb-1">Ore Lavoro</label>
                    <input type="number" name="ore_impiegate" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" min="0" step="0.1" required>
                </div>
            </div>

            {{-- NOTE --}}
            <div class="mb-6">
                <label class="block text-gray-300 mb-1">Note</label>
                <textarea name="note" rows="2" class="w-full bg-gray-900 border-gray-700 text-white rounded px-3 py-2" placeholder="Eventuali note..."></textarea>
            </div>

            <button type="submit" id="btnSubmit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded shadow-lg transition duration-200">
                Registra Produzione
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const destCommessa = document.getElementById('dest_commessa');
        const destMagazzino = document.getElementById('dest_magazzino');
        const commessaField = document.getElementById('commessaField');
        const commessaSelect = document.getElementById('commessaSelect');
        const tipoSelect = document.getElementById('tipoSelect');

        const unitaPezzo = document.getElementById('unita_pezzo');
        const unitaPedana = document.getElementById('unita_pedana');
        const fieldPedana = document.getElementById('fieldPezziPerPedana');
        const fieldOperatoriExtra = document.getElementById('fieldOperatoriExtra');
        const labelPezzi = document.getElementById('labelPezzi');
        const infoSaldo = document.getElementById('infoSaldo');

        const inputPezzi = document.getElementById('inputPezzi');
        const inputPezziPerPedana = document.getElementById('inputPezziPerPedana');
        
        let saldoAttuale = 0;

        function toggleUnita() {
            const isPedana = unitaPedana.checked;
            fieldPedana.classList.toggle('hidden', !isPedana);
            fieldOperatoriExtra.classList.toggle('hidden', !isPedana);
            infoSaldo.classList.toggle('hidden', !isPedana);
            labelPezzi.innerText = isPedana ? "N. Pedane" : "Q.tà Pezzi";
        }

        function aggiornaTipi() {
            const isMagazzino = destMagazzino.checked;
            let url = '';

            if (isMagazzino) {
                commessaField.classList.add('hidden');
                commessaSelect.value = ''; // Azzera la commessa se scegli magazzino
                url = '/tipi'; 
            } else {
                commessaField.classList.remove('hidden');
                if (!commessaSelect.value) {
                    tipoSelect.innerHTML = '<option value="">Scegli prima una commessa</option>';
                    infoSaldo.innerText = '';
                    return;
                }
                url = '/commesse/' + commessaSelect.value + '/tipi';
            }

            tipoSelect.innerHTML = '<option>Caricamento...</option>';

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    tipoSelect.innerHTML = '<option value="">Seleziona articolo...</option>';
                    data.forEach(t => {
                        const opt = document.createElement('option');
                        opt.value = t.id;
                        opt.text = t.nome; // Il controller aggiornato mette già il saldo nel nome
                        opt.dataset.saldo = t.saldo;
                        tipoSelect.add(opt);
                    });
                })
                .catch(() => {
                    tipoSelect.innerHTML = '<option value="">Errore dati</option>';
                });
        }

        // Aggiorna il badge del saldo quando cambia l'articolo selezionato
        tipoSelect.addEventListener('change', function() {
            const selected = tipoSelect.options[tipoSelect.selectedIndex];
            saldoAttuale = selected && selected.dataset.saldo ? parseFloat(selected.dataset.saldo) : 0;
            if (unitaPedana.checked) {
                infoSaldo.innerText = `Sfuso disponibile: ${saldoAttuale} pezzi`;
            }
        });

        // Controllo disponibilità prima dell'invio
        document.getElementById('prodForm').addEventListener('submit', function(e) {
            if (unitaPedana.checked) {
                const richiesti = inputPezzi.value * (inputPezziPerPedana.value || 0);
                if (richiesti > saldoAttuale) {
                    alert(`Errore: Non ci sono abbastanza pezzi sfusi! \nDisponibili: ${saldoAttuale} \nRichiesti per le pedane: ${richiesti}`);
                    e.preventDefault();
                }
            }
        });

        destCommessa.addEventListener('change', aggiornaTipi);
        destMagazzino.addEventListener('change', aggiornaTipi);
        commessaSelect.addEventListener('change', aggiornaTipi);
        unitaPezzo.addEventListener('change', toggleUnita);
        unitaPedana.addEventListener('change', toggleUnita);

        // Inizializzazione
        toggleUnita();
        aggiornaTipi();
    });
</script>
@endsection
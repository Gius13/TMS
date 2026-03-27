@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Elenco Commesse
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- NUOVA COMMESSA + FILTRO --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

            {{-- L'ufficio può creare nuove commesse --}}
            <a href="{{ route('commesse.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow-lg shadow-green-900/20 transition active:scale-95 font-bold">
                + Nuova Commessa
            </a>

            <form method="GET" action="{{ route('commesse.index') }}">
                <select name="stato"
                        onchange="this.form.submit()"
                        class="bg-gray-800 border border-gray-600 text-white rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tutte le Commesse</option>
                    <option value="attiva" {{ request('stato') == 'attiva' ? 'selected' : '' }}>Mostra solo Attive</option>
                    <option value="completata" {{ request('stato') == 'completata' ? 'selected' : '' }}>Mostra solo Completate</option>
                </select>
            </form>

        </div>


        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700 overflow-x-auto">

            <table class="min-w-[900px] w-full border border-gray-700 rounded-lg overflow-hidden text-sm">

                <thead class="bg-gray-800 text-gray-300 uppercase text-[11px] tracking-widest">
                    <tr>
                        <th class="p-3 text-left">Codice</th>
                        <th class="p-3 text-left">Descrizione</th>
                        <th class="p-3 text-center">Totale</th>
                        <th class="p-3 text-center">Prodotto</th>
                        <th class="p-3 text-left">Progressione</th>
                        <th class="p-3 text-center">Stato</th>
                        <th class="p-3 text-center">Azioni</th>
                    </tr>
                </thead>


                <tbody class="divide-y divide-gray-800">

                    @forelse($commesse as $commessa)

                    <tr class="hover:bg-gray-800/50 transition">

                        {{-- CODICE --}}
                        <td class="p-3 font-bold text-blue-400">
                            {{ $commessa->codice }}
                        </td>


                        {{-- DESCRIZIONE --}}
                        <td class="p-3 text-gray-300">
                            {{ $commessa->descrizione }}
                        </td>


                        {{-- QUANTITA --}}
                        <td class="p-3 text-center font-mono">
                            {{ number_format($commessa->quantita_totale, 0, ',', '.') }}
                        </td>


                        {{-- PRODOTTO --}}
                        <td class="p-3 text-center font-mono font-bold">
                            {{ number_format($commessa->totale_prodotto, 0, ',', '.') }}
                        </td>


                        {{-- PROGRESSIONE --}}
                        <td class="p-3 w-72">

                            {{-- Progression Bar Totale --}}
                            <div class="flex items-center space-x-2 mb-3">
                                <div class="flex-1 bg-gray-700 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all duration-500 {{ $commessa->percentuale >= 100 ? 'bg-blue-500' : 'bg-green-500' }}"
                                         style="width: {{ $commessa->percentuale }}%"></div>
                                </div>
                                <span class="text-[10px] font-black w-8">{{ $commessa->percentuale }}%</span>
                            </div>


                            {{-- Dettaglio per Tipo --}}
                            <div class="space-y-2">
                                @foreach($commessa->tipi as $tipo)
                                    @php
                                        $prodotti = $commessa->produzionePerTipo($tipo->id);
                                        $totale = $tipo->pivot->quantita;
                                        $perc = $totale > 0 ? round(($prodotti/$totale)*100) : 0;
                                    @endphp

                                    <div>
                                        <div class="text-[10px] text-gray-500 mb-0.5 flex justify-between uppercase font-bold">
                                            <span>{{ $tipo->nome }}</span>
                                            <span>{{ number_format($prodotti, 0, ',', '.') }} / {{ number_format($totale, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="w-full bg-gray-800 rounded-full h-1">
                                            <div class="bg-indigo-500 h-1 rounded-full" style="width: {{ $perc }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </td>


                        {{-- STATO --}}
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded text-[10px] font-black uppercase tracking-tighter
                                {{ $commessa->stato === 'attiva' ? 'bg-blue-600/20 text-blue-400 border border-blue-600/50' : 'bg-gray-700 text-gray-400' }}">
                                {{ $commessa->stato }}
                            </span>
                        </td>


                        {{-- AZIONI --}}
                        <td class="p-3">

                            <div class="flex justify-center gap-2">

                                {{-- Solo l'admin può modificare o eliminare --}}
                                @if(Auth::user()->canFullControl())

                                    {{-- Modifica --}}
                                    <a href="{{ route('commesse.edit', $commessa->id) }}"
                                       class="text-blue-400 hover:text-blue-300 transition text-xs font-bold uppercase p-1">
                                        Modifica
                                    </a>

                                    {{-- Chiudi / Riapri --}}
                                    @if($commessa->stato === 'attiva')
                                        <form method="POST" action="{{ route('commesse.chiudi', $commessa) }}">
                                            @csrf
                                            <button class="text-yellow-500 hover:text-yellow-400 transition text-xs font-bold uppercase p-1">
                                                Chiudi
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('commesse.riapri', $commessa) }}">
                                            @csrf
                                            <button class="text-green-500 hover:text-green-400 transition text-xs font-bold uppercase p-1">
                                                Riapri
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Elimina --}}
                                    <form method="POST" action="{{ route('commesse.destroy', $commessa->id) }}"
                                          onsubmit="return confirm('Attenzione! Questa azione è irreversibile. Sei sicuro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-500 hover:text-red-400 transition text-xs font-bold uppercase p-1">
                                            Elimina
                                        </button>
                                    </form>

                                @else
                                    <span class="text-[10px] text-gray-600 italic uppercase">Sola Lettura</span>
                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="p-12 text-center text-gray-500 italic">
                            Nessuna commessa presente nel database.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

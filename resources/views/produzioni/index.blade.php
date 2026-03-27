@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Elenco Produzioni
</h2>
@endsection

@section('content')

<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

        {{-- BARRA DEI FILTRI --}}
        <div class="bg-gray-900 border border-gray-700 rounded-lg p-4 shadow-lg">
            <form method="GET" action="{{ route('produzioni.index') }}" class="flex flex-wrap items-end gap-4">

                {{-- Filtro Destinazione --}}
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 tracking-wider">Destinazione</label>
                    <select name="destinazione" class="w-full bg-gray-800 border-gray-700 rounded text-white text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tutte le destinazioni</option>
                        <option value="magazzino" {{ request('destinazione') == 'magazzino' ? 'selected' : '' }}>Solo Magazzino</option>
                        <option value="commessa" {{ request('destinazione') == 'commessa' ? 'selected' : '' }}>Solo Commesse</option>
                    </select>
                </div>

                {{-- Filtro Commessa --}}
                <div class="flex-1 min-w-[250px]">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 tracking-wider">Filtra per Commessa</label>
                    <select name="commessa_id" class="w-full bg-gray-800 border-gray-700 rounded text-white text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tutte le Commesse</option>
                        @foreach($commesse as $c)
                            <option value="{{ $c->id }}" {{ request('commessa_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->codice }} - {{ $c->descrizione }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Bottoni Filtro --}}
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded text-sm font-bold transition shadow-lg shadow-blue-900/20">
                        Applica
                    </button>

                    @if(request()->anyFilled(['destinazione', 'commessa_id']))
                        <a href="{{ route('produzioni.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABELLA --}}
        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">

            <div class="mb-4 flex justify-between items-center">
                <div class="text-gray-400 text-sm">
                    Record trovati:
                    <span class="text-white font-semibold">
                        {{ $produzioni->total() }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    {{-- NUOVO TASTO STAMPA PDF --}}
                    <a href="{{ route('produzioni.pdf', request()->all()) }}"
                        class="bg-red-700 hover:bg-red-600 text-white px-5 py-2 rounded-lg shadow transition text-sm font-bold flex items-center gap-2">
                        <span>📄</span> Stampa PDF
                    </a>

                    <a href="{{ route('produzioni.create') }}"
                        class="bg-green-600 hover:bg-green-700 px-5 py-2 rounded-lg shadow transition text-sm font-bold">
                        + Aggiungi Produzione
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-800 text-gray-300 uppercase text-xs">
                        <tr>
                            <th class="p-3 text-left">Data</th>
                            <th class="p-3 text-left">Commessa</th>
                            <th class="p-3 text-left">Tipo</th>
                            <th class="p-3 text-left">Operatore</th>
                            <th class="p-3 text-left">Pezzi</th>
                            <th class="p-3 text-left">Ore</th>
                            <th class="p-3 text-left">Resa</th>
                            <th class="p-3 text-left">Note</th>
                            <th class="p-3 text-center">Azioni</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">
                    @forelse($produzioni as $produzione)
                        @php
                            $resa = $produzione->ore_impiegate > 0
                                ? round($produzione->pezzi_prodotti / $produzione->ore_impiegate, 2)
                                : null;
                        @endphp

                        <tr class="hover:bg-gray-800/50 transition">
                            <td class="p-3 text-gray-300">
                                {{ \Carbon\Carbon::parse($produzione->data)->format('d/m/Y') }}
                            </td>

                            <td class="p-3">
                                @if($produzione->commessa)
                                    <span class="bg-blue-600/20 text-blue-300 border border-blue-600/50 px-2 py-1 rounded text-[10px] font-bold uppercase">
                                        {{ $produzione->commessa->codice }}
                                    </span>
                                @else
                                    <span class="bg-green-600/20 text-green-300 border border-green-600/50 px-2 py-1 rounded text-[10px] font-bold uppercase">
                                        MAGAZZINO
                                    </span>
                                @endif
                            </td>

                            <td class="p-3 text-gray-200">{{ $produzione->tipo->nome ?? '-' }}</td>
                            <td class="p-3 text-gray-400">{{ $produzione->user->name ?? '-' }}</td>

                            <td class="p-3 font-semibold {{ $produzione->pezzi_prodotti < 0 ? 'text-red-400' : 'text-white' }}">
                                {{ number_format($produzione->pezzi_prodotti, 0, ',', '.') }}
                            </td>

                            <td class="p-3 text-gray-400">{{ $produzione->ore_impiegate ?? '-' }}</td>

                            <td class="p-3 font-semibold">
                                @if($resa)
                                    <span class="text-green-400">{{ number_format($resa, 1, ',', '.') }} <small>pz/h</small></span>
                                @else
                                    <span class="text-gray-600">—</span>
                                @endif
                            </td>

                            <td class="p-3 text-gray-400 max-w-[150px] truncate" title="{{ $produzione->note }}">
                                @if($produzione->note)
                                    {{ trim(explode('ID-ORIGINE:', $produzione->note)[0]) ?: '-' }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="p-3 text-center">
                                @if(Auth::user()->canFullControl())
                                    <form action="{{ route('produzioni.destroy', $produzione->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Attenzione: eliminando questo record modificherai la giacenza di magazzino. Confermi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-500 hover:text-red-400 font-bold transition text-[10px] uppercase border border-red-900/30 px-2 py-1 rounded hover:bg-red-900/10">
                                            Elimina
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-gray-600 italic uppercase">Log</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-gray-500 italic">
                                Nessun record trovato.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $produzioni->links() }}
            </div>

        </div>
    </div>
</div>

@endsection

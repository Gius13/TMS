@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Elenco Produzioni
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

            <div class="mb-4 flex justify-between items-center">

                <div class="text-gray-400 text-sm">
                    Totale produzioni:
                    <span class="text-white font-semibold">
                        {{ $produzioni->count() }}
                    </span>
                </div>

                <a href="{{ route('produzioni.create') }}"
                   class="bg-green-600 hover:bg-green-700 px-5 py-2 rounded shadow transition">
                    + Aggiungi Produzione
                </a>

            </div>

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
                        <th class="p-3 text-left">Azioni</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-700">

                @forelse($produzioni as $produzione)

                    @php
                        $resa = $produzione->ore_impiegate > 0
                            ? round($produzione->pezzi_prodotti / $produzione->ore_impiegate, 2)
                            : null;
                    @endphp

                    <tr class="hover:bg-gray-800 transition">

                        {{-- DATA --}}
                        <td class="p-3">
                            {{ \Carbon\Carbon::parse($produzione->data)->format('d/m/Y') }}
                        </td>

                        {{-- COMMESSA --}}
                        <td class="p-3">

                            @if($produzione->commessa)

                                <span class="bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                    {{ $produzione->commessa->codice }}
                                </span>

                            @else

                                <span class="bg-green-600 text-white px-2 py-1 rounded text-xs">
                                    MAGAZZINO
                                </span>

                            @endif

                        </td>

                        {{-- TIPO --}}
                        <td class="p-3">
                            {{ $produzione->tipo->nome ?? '-' }}
                        </td>

                        {{-- OPERATORE --}}
                        <td class="p-3 text-gray-300">
                            {{ $produzione->user->name ?? '-' }}
                        </td>

                        {{-- PEZZI --}}
                        <td class="p-3 font-semibold text-white">
                            {{ $produzione->pezzi_prodotti }}
                        </td>

                        {{-- ORE --}}
                        <td class="p-3">
                            {{ $produzione->ore_impiegate ?? '-' }}
                        </td>

                        {{-- RESA --}}
                        <td class="p-3 font-semibold">

                            @if($resa)

                                <span class="text-green-400">
                                    {{ $resa }} pz/h
                                </span>

                            @else

                                <span class="text-gray-500">
                                    —
                                </span>

                            @endif

                        </td>

                        {{-- NOTE --}}
                        <td class="p-3 text-gray-400">
                            {{ $produzione->note ?? '-' }}
                        </td>

                        {{-- AZIONI --}}
                        <td class="p-3">

                            <form action="{{ route('produzioni.destroy', $produzione->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Sei sicuro di voler eliminare questa produzione?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-xs">
                                    Elimina
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9"
                            class="p-6 text-center text-gray-400">

                            Nessuna produzione registrata

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

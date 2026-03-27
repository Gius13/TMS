@extends('layouts.app')

@section('header')
    <h2 class="text-xl font-semibold text-white">Giacenze Globali</h2>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 border border-gray-700 shadow-xl rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-gray-300 border-b border-gray-700">
                        <th class="py-4 px-4 font-bold text-xs uppercase text-white">Articolo</th>

                        {{-- SEZIONE STOCK --}}
                        <th class="py-4 px-4 font-bold text-xs uppercase text-center border-l border-gray-700 bg-gray-800/50">Sfusi Magazzino</th>
                        <th class="py-4 px-4 font-bold text-xs uppercase text-center bg-gray-800/50 text-orange-400">Pedane Magazzino</th>

                        {{-- SEZIONE COMMESSE --}}
                        <th class="py-4 px-4 font-bold text-xs uppercase text-center border-l border-gray-700 bg-blue-900/20 text-blue-100">Sfusi Ordini</th>
                        <th class="py-4 px-4 font-bold text-xs uppercase text-center bg-blue-900/20 text-blue-400">Pedane Ordini</th>

                        {{-- TOTALE --}}
                        <th class="py-4 px-4 font-bold text-xs uppercase text-right border-l border-gray-700 text-green-400">Totale Reale</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($magazzino as $item)
                    <tr class="hover:bg-gray-800/40 transition">
                        <td class="py-4 px-4 font-bold text-white">
                            {{ $item->nome }}
                        </td>

                        {{-- STOCK LIBERO --}}
                        <td class="py-4 px-4 text-center border-l border-gray-800 text-gray-400">
                            {{ number_format($item->sfusi_liberi, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-orange-400">
                            {{ $item->pedane_libere }}
                        </td>

                        {{-- IMPEGNATO COMMESSE --}}
                        <td class="py-4 px-4 text-center border-l border-gray-800 text-gray-400 bg-blue-900/5">
                            {{ number_format($item->sfusi_impegnati, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-blue-400 bg-blue-900/5">
                            {{ $item->pedane_impegnate }}
                        </td>

                        {{-- TOTALE GLOBALE --}}
                        <td class="py-4 px-4 text-right border-l border-gray-800 bg-gray-800/20">
                            <div class="flex flex-col">
                                <span class="text-xl font-black text-green-400 leading-tight">
                                    {{ number_format($item->giacenza_totale, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-gray-500 uppercase tracking-tighter">
                                    di cui {{ number_format($item->pezzi_in_pedane, 0, ',', '.') }} in pedana
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- LEGENDA RAPIDA --}}
        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-800/50 p-3 rounded border border-gray-700 text-xs text-gray-400">
                <strong class="text-orange-400">Pedane Magazzino:</strong> Unità di carico pronte ma non assegnate a ordini specifici.
            </div>
            <div class="bg-gray-800/50 p-3 rounded border border-gray-700 text-xs text-gray-400">
                <strong class="text-blue-400">Pedane Ordini:</strong> Merce imballata e dedicata esclusivamente alle commesse aperte.
            </div>
            <div class="bg-gray-800/50 p-3 rounded border border-gray-700 text-xs text-gray-400">
                <strong class="text-green-400">Totale Reale:</strong> Somma fisica di ogni pezzo presente in stabilimento (Sfusi + Imballati).
            </div>
        </div>

    </div>
</div>
@endsection

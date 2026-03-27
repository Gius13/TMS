@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">Dashboard Produzione Giornaliera</h2>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- ROW 1: KPI CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            {{-- Pezzi Totali --}}
            <div class="bg-gray-900 border border-gray-700 p-6 rounded-xl shadow-lg">
                <div class="text-gray-500 text-xs font-bold uppercase mb-1">Pezzi Prodotti Oggi</div>
                <div class="text-3xl font-black text-blue-500">{{ number_format($totalePezzi, 0, ',', '.') }}</div>
                <div class="text-gray-600 text-[10px] mt-1 italic">Volume totale calcolato</div>
            </div>

            {{-- Pedane Chiuse --}}
            <div class="bg-gray-900 border border-gray-700 p-6 rounded-xl shadow-lg">
                <div class="text-gray-500 text-xs font-bold uppercase mb-1">Pedane Chiuse Oggi</div>
                <div class="text-3xl font-black text-green-500">{{ $totalePedane }}</div>
                <div class="text-gray-600 text-[10px] mt-1 italic">Unità fisiche stoccate</div>
            </div>

            {{-- Ore Lavorate --}}
            <div class="bg-gray-900 border border-gray-700 p-6 rounded-xl shadow-lg">
                <div class="text-gray-500 text-xs font-bold uppercase mb-1">Ore Dichiarate Oggi</div>
                <div class="text-3xl font-black text-yellow-500">{{ number_format($totaleOre, 1, ',', '.') }} <small class="text-sm">h</small></div>
                <div class="text-gray-600 text-[10px] mt-1 italic">Somma tempi operatori</div>
            </div>

            {{-- Resa Media --}}
            <div class="bg-gray-900 border border-gray-700 p-6 rounded-xl shadow-lg">
                <div class="text-gray-500 text-xs font-bold uppercase mb-1">Resa Media Odierna</div>
                <div class="text-3xl font-black text-purple-500">{{ number_format($resaMedia, 0, ',', '.') }} <small class="text-sm">pz/h</small></div>
                <div class="text-gray-600 text-[10px] mt-1 italic">Efficienza media</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- RECAP ARTICOLI DI OGGI --}}
            <div class="lg:col-span-2 bg-gray-900 border border-gray-700 rounded-xl shadow-xl p-6">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                    <span class="mr-2">📊</span> Produzione per Articolo (Oggi)
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-gray-500 uppercase text-[10px] border-b border-gray-800">
                            <tr>
                                <th class="pb-3">Articolo</th>
                                <th class="pb-3 text-center">Pezzi</th>
                                <th class="pb-3 text-center">Pedane</th>
                                <th class="pb-3 text-center">Ore</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($recapArticoli as $item)
                            <tr class="hover:bg-gray-800/30">
                                <td class="py-4 font-bold text-gray-200">{{ $item['nome'] }}</td>
                                <td class="py-4 text-center font-mono text-blue-400">{{ number_format($item['pezzi'], 0, ',', '.') }}</td>
                                <td class="py-4 text-center">{{ $item['pedane'] }}</td>
                                <td class="py-4 text-center text-gray-400">{{ $item['ore'] }}h</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-gray-600 italic">Nessuna produzione registrata oggi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ULTIME ATTIVITÀ --}}
            <div class="bg-gray-900 border border-gray-700 rounded-xl shadow-xl p-6">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                    <span class="mr-2">🔔</span> Ultime Operazioni
                </h3>
                <div class="space-y-4">
                    @foreach($ultimeAttivita as $act)
                    <div class="flex items-start border-l-2 {{ $act->pezzi_prodotti < 0 ? 'border-red-500' : 'border-blue-500' }} pl-3 py-1">
                        <div class="flex-1">
                            <div class="text-xs font-bold {{ $act->pezzi_prodotti < 0 ? 'text-red-400' : 'text-blue-400' }}">
                                {{ $act->pezzi_prodotti < 0 ? 'SPEDIZIONE / SCARICO' : 'PRODUZIONE' }}
                            </div>
                            <div class="text-sm text-gray-200 font-medium">{{ $act->tipo->nome }}</div>
                            <div class="text-[10px] text-gray-500">
                                @if($act->note)
                                    {{ trim(explode('ID-ORIGINE:', $act->note)[0]) ?: 'Nessuna nota' }}
                                @else
                                    {{ $act->commessa ? 'Commessa: '.$act->commessa->codice : 'Magazzino' }}
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-white">{{ number_format($act->pezzi_prodotti, 0) }}</div>
                            <div class="text-[10px] text-gray-600">{{ \Carbon\Carbon::parse($act->created_at)->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('produzioni.index') }}" class="block text-center mt-6 text-xs font-bold text-gray-500 hover:text-white transition uppercase tracking-widest">Vedi tutto lo storico</a>
            </div>

        </div>

        {{-- PROGRESSO COMMESSE ATTIVE --}}
        <div class="bg-gray-900 border border-gray-700 rounded-xl shadow-xl p-6">
            <h3 class="text-lg font-bold text-white mb-6">🎯 Stato Avanzamento Commesse Attive</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($commesseAttive as $commessa)
                <div class="bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm font-black text-blue-400 uppercase">{{ $commessa->codice }}</span>
                        <span class="text-[10px] bg-blue-600 text-white px-2 py-0.5 rounded-full">{{ $commessa->percentuale }}%</span>
                    </div>
                    <div class="text-xs text-gray-400 mb-3 truncate">{{ $commessa->descrizione }}</div>

                    {{-- Barra progresso --}}
                    <div class="w-full bg-gray-700 rounded-full h-1.5 mb-2">
                        <div class="bg-blue-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ $commessa->percentuale }}%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] text-gray-500">
                        <span>{{ number_format($commessa->totale_prodotto, 0) }} pz</span>
                        <span>Target: {{ number_format($commessa->quantita_totale, 0) }} pz</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection

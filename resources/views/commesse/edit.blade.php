@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Modifica Commessa: {{ $commessa->codice }}
</h2>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        {{-- RIGA CORRETTA: Diciamo al form di inviare l'aggiornamento a questa specifica commessa --}}
        <form method="POST" action="{{ route('commesse.update', $commessa->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- SEZIONE 1: Dati Anagrafici --}}
            <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">
                <h3 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Dati Principali</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-gray-400 text-sm">Codice Commessa</label>
                        <input type="text" name="codice" value="{{ old('codice', $commessa->codice) }}" required
                               class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white">
                        @error('codice') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- AGGIORNATO: Da Cliente a Descrizione --}}
                    <div>
                        <label class="block mb-1 text-gray-400 text-sm">Descrizione / Nome</label>
                        <input type="text" name="descrizione" value="{{ old('descrizione', $commessa->descrizione) }}" required
                               class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white">
                        @error('descrizione') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- SEZIONE 2: Articoli e Quantità --}}
            <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">
                <h3 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">Articoli Richiesti (Modifica Quantità)</h3>
                <p class="text-sm text-gray-400 mb-6">Inserisci o modifica la quantità per gli articoli desiderati. Inserisci 0 o lascia vuoto per rimuovere un articolo dalla commessa.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                    @foreach($tipi as $tipo)
                        @php
                            // Cerchiamo se questo tipo è già presente nella commessa per estrarne la quantità
                            $tipoInCommessa = $commessa->tipi->firstWhere('id', $tipo->id);
                            $quantitaAttuale = $tipoInCommessa ? $tipoInCommessa->pivot->quantita : '';
                        @endphp

                        <div class="flex items-center justify-between p-3 bg-gray-800/50 border border-gray-700 rounded hover:bg-gray-800 transition">
                            <label for="tipo_{{ $tipo->id }}" class="font-medium cursor-pointer">
                                {{ $tipo->nome }}
                            </label>

                            <div class="flex items-center space-x-2">
                                <input type="number"
                                       id="tipo_{{ $tipo->id }}"
                                       name="quantita[{{ $tipo->id }}]"
                                       value="{{ old('quantita.'.$tipo->id, $quantitaAttuale) }}"
                                       min="0"
                                       placeholder="0"
                                       class="w-24 bg-gray-900 border border-gray-600 rounded px-2 py-1 text-right text-white focus:border-blue-500">
                                <span class="text-xs text-gray-500">pz</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- BOTTONI SALVATAGGIO --}}
            <div class="flex justify-end space-x-4">
                <a href="{{ route('commesse.index') }}" class="bg-gray-700 hover:bg-gray-600 text-white font-bold px-6 py-2 rounded transition">
                    Annulla
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded transition shadow-lg shadow-blue-500/30">
                    Salva Modifiche
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

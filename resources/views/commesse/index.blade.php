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

            <a href="{{ route('commesse.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow w-fit">
                + Nuova Commessa
            </a>

            <form method="GET" action="{{ route('commesse.index') }}">

                <select name="stato"
                        onchange="this.form.submit()"
                        class="bg-gray-800 border border-gray-600 text-white rounded px-3 py-2">

                    <option value="">Tutte</option>

                    <option value="attiva"
                        {{ request('stato') == 'attiva' ? 'selected' : '' }}>
                        Attive
                    </option>

                    <option value="completata"
                        {{ request('stato') == 'completata' ? 'selected' : '' }}>
                        Completate
                    </option>

                </select>

            </form>

        </div>


        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white overflow-x-auto">

            <table class="min-w-[900px] w-full border border-gray-700 rounded-lg overflow-hidden">

                <thead class="bg-gray-800 text-gray-300">

                    <tr>

                        <th class="p-3 text-left">Codice</th>
                        <th class="p-3 text-left">Descrizione</th>
                        <th class="p-3 text-left">Totale</th>
                        <th class="p-3 text-left">Prodotto</th>
                        <th class="p-3 text-left">Progressione</th>
                        <th class="p-3 text-left">Stato</th>
                        <th class="p-3 text-left">Azioni</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($commesse as $commessa)

                    <tr class="border-t border-gray-700 hover:bg-gray-800">

                        {{-- CODICE --}}
                        <td class="p-3 font-semibold">
                            {{ $commessa->codice }}
                        </td>


                        {{-- DESCRIZIONE --}}
                        <td class="p-3">
                            {{ $commessa->descrizione }}
                        </td>


                        {{-- QUANTITA --}}
                        <td class="p-3">
                            {{ $commessa->quantita_totale }}
                        </td>


                        {{-- PRODOTTO --}}
                        <td class="p-3">
                            {{ $commessa->totale_prodotto }}
                        </td>


                        {{-- PROGRESSIONE --}}
                        <td class="p-3 w-72">

                            {{-- progressione totale --}}
                            <div class="w-full bg-gray-700 rounded mb-3">

                                <div
                                    class="text-xs font-medium text-white text-center p-1 rounded
                                    {{ $commessa->percentuale == 100 ? 'bg-blue-600' : 'bg-green-500' }}"
                                    style="width: {{ $commessa->percentuale }}%">

                                    {{ $commessa->percentuale }}%

                                </div>

                            </div>


                            {{-- progressione per tipo --}}
                            @foreach($commessa->tipi as $tipo)

                                @php

                                    $prodotti = $commessa->produzionePerTipo($tipo->id);

                                    $totale = $tipo->pivot->quantita;

                                    $perc = $totale > 0 ? round(($prodotti/$totale)*100) : 0;

                                @endphp


                                <div class="mb-2">

                                    <div class="text-xs text-gray-300 mb-1 flex justify-between">

                                        <span>{{ $tipo->nome }}</span>

                                        <span>{{ $prodotti }} / {{ $totale }}</span>

                                    </div>


                                    <div class="w-full bg-gray-700 rounded">

                                        <div
                                            class="bg-indigo-500 text-xs text-white text-center rounded"
                                            style="width: {{ $perc }}%">

                                            {{ $perc }}%

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </td>


                        {{-- STATO --}}
                        <td class="p-3">

                            <span class="
                                px-3 py-1 rounded text-sm font-semibold
                                {{ $commessa->stato === 'attiva'
                                    ? 'bg-blue-600'
                                    : 'bg-gray-600' }}">

                                {{ ucfirst($commessa->stato) }}

                            </span>

                        </td>


                        {{-- AZIONI --}}
                        <td class="p-3">

                            <div class="flex flex-wrap gap-2">

                                @if(auth()->user()->isAdmin())

                                    @if($commessa->stato === 'attiva')

                                        <form method="POST"
                                              action="{{ route('commesse.chiudi', $commessa) }}">
                                            @csrf
                                            <button
                                                class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm">
                                                Chiudi
                                            </button>
                                        </form>

                                    @else

                                        <form method="POST"
                                              action="{{ route('commesse.riapri', $commessa) }}">
                                            @csrf
                                            <button
                                                class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-sm">
                                                Riapri
                                            </button>
                                        </form>

                                    @endif


                                    <form method="POST"
                                          action="{{ route('commesse.destroy', $commessa->id) }}"
                                          onsubmit="return confirm('Sei sicuro di voler eliminare questa commessa?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="bg-red-800 hover:bg-red-900 px-3 py-1 rounded text-sm">

                                            Elimina

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="p-6 text-center text-gray-400">

                            Nessuna commessa presente

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

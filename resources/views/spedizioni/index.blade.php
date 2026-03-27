@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">Archivio Spedizioni</h2>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="bg-green-600 text-white px-4 py-3 rounded shadow-lg">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between items-center">
            {{-- Sia Admin che Ufficio possono creare --}}
            <a href="{{ route('spedizioni.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow-lg transition font-bold text-sm">+ Registra Spedizione</a>
        </div>

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700 overflow-x-auto">
            <table class="w-full border border-gray-700 rounded-lg overflow-hidden text-sm">
                <thead class="bg-gray-800 text-gray-300 uppercase text-[10px] tracking-widest">
                    <tr>
                        <th class="p-3 text-left">Data</th>
                        <th class="p-3 text-left">Cliente</th>
                        <th class="p-3 text-left">Articolo</th>
                        <th class="p-3 text-center">Pedane</th>
                        <th class="p-3 text-center">Pezzi Scalati</th>
                        <th class="p-3 text-left">Note / DDT</th>
                        <th class="p-3 text-center">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($spedizioni as $sped)
                    <tr class="hover:bg-gray-800/50 transition">
                        <td class="p-3 whitespace-nowrap text-gray-400">{{ \Carbon\Carbon::parse($sped->data)->format('d/m/Y') }}</td>
                        <td class="p-3 font-semibold text-blue-400">{{ $sped->cliente }}</td>
                        <td class="p-3 text-gray-200">{{ $sped->tipo->nome }}</td>
                        <td class="p-3 text-center font-bold text-red-400">- {{ $sped->pedane_spedite }}</td>
                        <td class="p-3 text-center text-gray-500 font-mono">
                            {{ number_format($sped->pedane_spedite * $sped->pezzi_per_pedana, 0, ',', '.') }} pz.
                        </td>

                        <td class="p-3 text-gray-400 max-w-[200px] truncate" title="{{ $sped->note }}">
                            {{ $sped->note ?? '-' }}
                        </td>

                        <td class="p-3 text-center">
                            {{-- Solo l'Admin può annullare lo scarico di magazzino --}}
                            @if(Auth::user()->canFullControl())
                                <form method="POST" action="{{ route('spedizioni.destroy', $sped->id) }}" onsubmit="return confirm('Vuoi annullare la spedizione? Le pedane torneranno disponibili in magazzino.')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-400 font-bold transition text-[10px] uppercase border border-red-900/30 px-2 py-1 rounded hover:bg-red-900/10">
                                        Annulla
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] text-gray-600 italic uppercase">Registrata</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-10 text-center text-gray-500 italic">Nessuna spedizione in archivio.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">
                {{ $spedizioni->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

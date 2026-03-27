@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Crea Utente
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div>
                    <label class="block mb-1 text-gray-400 text-sm">Username</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autocomplete="off"
                           placeholder="Inserisci nome utente"
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white focus:border-blue-500">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="block mb-1 text-gray-400 text-sm">Password</label>

                    <input type="password"
                           name="password"
                           required
                           placeholder="Minimo 4 caratteri"
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white focus:border-blue-500">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="block mb-1 text-gray-400 text-sm">Ruolo</label>

                    <select name="ruolo"
                            class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white focus:border-blue-500">

                        <option value="operaio" {{ old('ruolo') == 'operaio' ? 'selected' : '' }}>Operaio</option>

                        <option value="ufficio" {{ old('ruolo') == 'ufficio' ? 'selected' : '' }}>Ufficio</option>

                        {{-- Solo l'Admin può creare altri Admin --}}
                        @if(Auth::user()->isAdmin())
                            <option value="admin" {{ old('ruolo') == 'admin' ? 'selected' : '' }}>Amministratore</option>
                        @endif

                    </select>

                    <p class="text-[10px] text-gray-500 mt-1 italic">
                        * L'utente Ufficio può creare solo profili Operatore o Ufficio.
                    </p>

                    @error('ruolo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NUOVO CAMPO: MATRICOLA --}}
                <div class="mt-4">
                    <label class="block mb-1 text-gray-400 text-sm">Matricola (Opzionale - Per gli Operai)</label>

                    <input type="text"
                           name="matricola"
                           value="{{ old('matricola') }}"
                           placeholder="Es. OP-001"
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white focus:border-blue-500">
                    <p class="text-[10px] text-gray-400 mt-1">Identificativo univoco usato per la stampa delle etichette e la tracciabilità.</p>

                    @error('matricola')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end space-x-4 mt-8 pt-4 border-t border-gray-800">
                    <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-white transition text-sm">
                        Annulla
                    </a>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded shadow-lg shadow-blue-900/20 transition active:scale-95">
                        Salva Nuovo Utente
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection

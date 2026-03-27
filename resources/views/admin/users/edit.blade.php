@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Modifica Utente
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-1">Username</label>

                    <input type="text"
                           value="{{ $user->name }}"
                           disabled
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-gray-500 cursor-not-allowed">
                    <p class="text-xs text-gray-500 mt-1">Lo username non può essere modificato.</p>
                </div>

                <div class="mt-4">
                    <label class="block mb-1">Ruolo</label>

                    <select name="ruolo"
                            class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">

                        <option value="operaio"
                            {{ old('ruolo', $user->ruolo) == 'operaio' ? 'selected' : '' }}>
                            Operaio
                        </option>

                        <option value="admin"
                            {{ old('ruolo', $user->ruolo) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>

                    @error('ruolo')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NUOVO CAMPO: MATRICOLA --}}
                <div class="mt-4">
                    <label class="block mb-1">Matricola (Opzionale - Per gli Operai)</label>

                    <input type="text"
                           name="matricola"
                           value="{{ old('matricola', $user->matricola) }}"
                           placeholder="Es. OP-001"
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">
                    <p class="text-xs text-gray-400 mt-1">Identificativo univoco per l'operaio. Lascia vuoto per gli Admin.</p>

                    @error('matricola')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 mt-6 rounded transition">

                    Aggiorna Utente

                </button>

            </form>

        </div>

    </div>

</div>

@endsection

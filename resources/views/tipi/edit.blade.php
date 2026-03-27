@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Modifica Tipo
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

            <form method="POST" action="{{ route('tipi.update', $tipo) }}">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block text-sm mb-1">
                        Nome tipo
                    </label>

                    <input
                        type="text"
                        name="nome"
                        value="{{ old('nome', $tipo->nome) }}"
                        class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-white"
                        placeholder="Inserisci il nome del tipo"
                        required>

                </div>

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded transition">
                        Salva
                    </button>

                    <a
                        href="{{ route('tipi.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded transition flex items-center justify-center">
                        Annulla
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

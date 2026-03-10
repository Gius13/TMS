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
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">
                </div>

                <div class="mt-4">
                    <label class="block mb-1">Ruolo</label>

                    <select name="ruolo"
                            class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">

                        <option value="operaio"
                            {{ $user->ruolo == 'operaio' ? 'selected' : '' }}>
                            Operaio
                        </option>

                        <option value="admin"
                            {{ $user->ruolo == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>
                </div>

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 mt-6 rounded">

                    Aggiorna

                </button>

            </form>

        </div>

    </div>

</div>

@endsection

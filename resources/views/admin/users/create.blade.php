@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Crea Utente
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div>
                    <label class="block mb-1">Username</label>

                    <input type="text"
                           name="name"
                           required
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">
                </div>

                <div class="mt-4">
                    <label class="block mb-1">Password</label>

                    <input type="password"
                           name="password"
                           required
                           class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">
                </div>

                <div class="mt-4">
                    <label class="block mb-1">Ruolo</label>

                    <select name="ruolo"
                            class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2">

                        <option value="operaio">Operaio</option>
                        <option value="admin">Admin</option>

                    </select>
                </div>

                <button
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 mt-6 rounded">

                    Salva

                </button>

            </form>

        </div>

    </div>

</div>

@endsection

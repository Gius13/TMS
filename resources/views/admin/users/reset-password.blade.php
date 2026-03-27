@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-white leading-tight">
    Reset Password - {{ $user->name }}
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

            {{-- ERRORI VALIDAZIONE --}}
            @if ($errors->any())

                <div class="bg-red-600 text-white px-4 py-3 rounded mb-4 shadow">

                    <ul class="list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <form method="POST"
                  action="{{ route('admin.users.resetPassword', $user) }}">

                @csrf


                {{-- Nuova Password --}}
                <div class="mb-4">

                    <label class="block mb-2 text-sm font-medium">
                        Nuova Password
                    </label>

                    <input type="password"
                           name="password"
                           class="w-full p-2 rounded bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500"
                           required>

                </div>


                {{-- Conferma Password --}}
                <div class="mb-6">

                    <label class="block mb-2 text-sm font-medium">
                        Conferma Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="w-full p-2 rounded bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500"
                           required>

                </div>


                {{-- Bottoni --}}
                <div class="flex justify-between">

                    <a href="{{ route('admin.users.index') }}"
                       class="text-gray-400 hover:text-white">

                        Annulla

                    </a>


                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded shadow transition">

                        Conferma Reset

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

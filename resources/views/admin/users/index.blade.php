@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-white leading-tight">
    Gestione Utenti
</h2>
@endsection

@section('content')

<div class="py-6">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white border border-gray-700">

            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div id="alert-success"
                     class="flex justify-between items-center bg-green-600 text-white px-4 py-3 rounded mb-6 shadow-lg transition-opacity duration-500">
                    <span>{{ session('success') }}</span>
                    <button onclick="closeAlert()" class="ml-4 text-white hover:text-gray-200 font-bold text-lg">✕</button>
                </div>

                <script>
                    function closeAlert() {
                        const alert = document.getElementById('alert-success');
                        if(alert) {
                            alert.style.opacity = '0';
                            setTimeout(() => alert.remove(), 500);
                        }
                    }
                    setTimeout(closeAlert, 4000);
                </script>
            @endif

            {{-- Bottone Nuovo Utente --}}
            <div class="mb-6 flex justify-between items-center">
                <a href="{{ route('admin.users.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow transition font-bold text-sm">
                    + Nuovo Utente
                </a>

                <span class="text-gray-500 text-xs italic">
                    * Solo gli Amministratori possono modificare o eliminare gli utenti.
                </span>
            </div>

            {{-- Tabella --}}
            <div class="overflow-x-auto">

                <table class="w-full border border-gray-700 rounded-lg overflow-hidden">

                    <thead class="bg-gray-800 text-gray-300 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="p-3 text-left">Username</th>
                            <th class="p-3 text-left">Matricola</th>
                            <th class="p-3 text-left">Ruolo</th>
                            <th class="p-3 text-center">Azioni</th>
                        </tr>
                    </thead>

                    <tbody class="bg-gray-900">
                        @foreach($users as $user)
                            <tr class="border-t border-gray-700 hover:bg-gray-800 transition">

                                {{-- Username --}}
                                <td class="p-3 font-medium text-white">
                                    {{ $user->name }}
                                </td>

                                {{-- Matricola --}}
                                <td class="p-3 text-gray-400 font-mono">
                                    {{ $user->matricola ? $user->matricola : '-' }}
                                </td>

                                {{-- Ruolo --}}
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold text-white uppercase
                                        {{ $user->ruolo === 'admin' ? 'bg-green-600' : ($user->ruolo === 'ufficio' ? 'bg-orange-500' : 'bg-blue-600') }}">
                                        {{ $user->ruolo }}
                                    </span>
                                </td>

                                {{-- Azioni --}}
                                <td class="p-3 text-center">

                                    {{-- Se l'utente ha controllo totale (Admin) mostriamo i tasti --}}
                                    @if(Auth::user()->canFullControl())
                                        <div class="flex justify-center space-x-4">
                                            {{-- Modifica --}}
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                               class="text-blue-400 hover:text-blue-300 font-medium transition text-xs uppercase">
                                                Modifica
                                            </a>

                                            {{-- Reset Password --}}
                                            <a href="{{ route('admin.users.resetPasswordForm', $user) }}"
                                               onclick="return confirm('Vuoi procedere al reset della password per {{ $user->name }}?')"
                                               class="text-yellow-400 hover:text-yellow-300 font-medium transition text-xs uppercase">
                                                Psw
                                            </a>

                                            {{-- Elimina --}}
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Sei sicuro di voler eliminare questo utente?')"
                                                        class="text-red-500 hover:text-red-400 font-medium transition text-xs uppercase">
                                                    Elimina
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-600 text-[10px] italic uppercase">Sola Lettura</span>
                                    @endif

                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

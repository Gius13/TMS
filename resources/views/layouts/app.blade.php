<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Produzione') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-900 text-gray-200">

<div class="min-h-screen bg-gray-900 flex flex-col">

    {{-- NAVBAR --}}
    @include('layouts.navigation')

    {{-- HEADER --}}
    @hasSection('header')
        <header class="bg-slate-800 shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                @yield('header')
            </div>
        </header>
    @endif

    {{-- CONTENUTO PRINCIPALE --}}
    <main class="flex-1 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Messaggi successo --}}
            @if(session('success'))
                <div class="mb-4 p-4 rounded bg-green-700 text-green-100">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errori --}}
            @if ($errors->any())
                <div class="mb-4 p-4 rounded bg-red-700 text-red-100">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>
    </main>

</div>

</body>
</html>

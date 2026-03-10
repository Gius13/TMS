@extends('layouts.app')

@section('content')

<div class="py-6">
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

<h2 class="text-xl font-semibold mb-4">
Modifica Tipo
</h2>

<form method="POST" action="{{ route('tipi.update', ['tipi' => $tipi->id]) }}">

@csrf
@method('PUT')

<div class="mb-4">

<label class="block text-sm mb-1">
Nome tipo
</label>

<input
type="text"
name="nome"
value="{{ old('nome', $tipi->nome) }}"
class="w-full border rounded px-3 py-2"
required>

</div>

<button
type="submit"
class="bg-blue-600 text-white px-4 py-2 rounded">
Salva
</button>

</form>

</div>
</div>

@endsection

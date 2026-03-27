@extends('layouts.app')

@section('header')
<h2 class="text-xl font-semibold text-white">
    Gestione Tipi
</h2>
@endsection

@section('content')

<div class="py-6">

<div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

<div class="bg-gray-900 shadow-xl rounded-lg p-6 text-white">

<div class="flex justify-between mb-4">

<a href="{{ route('tipi.create') }}"
class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded">
+ Nuovo Tipo
</a>

</div>

<table class="min-w-full text-sm">

<thead class="bg-gray-800 text-gray-300">

<tr>
<th class="p-3 text-left">ID</th>
<th class="p-3 text-left">Nome</th>
<th class="p-3 text-left">Azioni</th>
</tr>

</thead>

<tbody class="divide-y divide-gray-700">

@foreach($tipi as $tipo)

<tr class="hover:bg-gray-800">

<td class="p-3">{{ $tipo->id }}</td>

<td class="p-3">{{ $tipo->nome }}</td>

<td class="p-3 flex gap-2">

<a href="{{ route('tipi.edit',$tipo->id) }}"
class="bg-yellow-500 px-3 py-1 rounded text-xs">
Modifica
</a>

<form action="{{ route('tipi.destroy',$tipo->id) }}"
method="POST"
onsubmit="return confirm('Eliminare il tipo?')">

@csrf
@method('DELETE')

<button class="bg-red-600 px-3 py-1 rounded text-xs">
Elimina
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection

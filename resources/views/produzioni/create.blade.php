@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-10">

<div class="bg-gray-800 shadow rounded-lg p-6">

<h2 class="text-xl font-bold text-white mb-6">
Nuova Produzione
</h2>

{{-- Errori --}}
@if ($errors->any())
<div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded mb-6">

<ul class="list-disc ml-5">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>

</div>
@endif


<form action="{{ route('produzioni.store') }}" method="POST">

@csrf


{{-- DESTINAZIONE PRODUZIONE --}}
<div class="mb-6">

<label class="block text-gray-300 mb-2">
Destinazione Produzione
</label>

<div class="flex gap-6">

<label class="flex items-center gap-2 text-gray-300">
<input type="radio" name="destinazione" value="commessa" checked id="dest_commessa">
Produzione per Commessa
</label>

<label class="flex items-center gap-2 text-gray-300">
<input type="radio" name="destinazione" value="magazzino" id="dest_magazzino">
Produzione per Magazzino
</label>

</div>

</div>


{{-- DATA --}}
<div class="mb-4">

<label class="block text-gray-300 mb-1">
Data
</label>

<input type="date"
name="data"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2"
value="{{ old('data', date('Y-m-d')) }}"
required>

</div>


{{-- COMMESSA --}}
<div class="mb-4" id="commessaField">

<label class="block text-gray-300 mb-1">
Commessa
</label>

<select name="commessa_id"
id="commessaSelect"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2">

<option value="">Seleziona una commessa</option>

@foreach($commesse as $commessa)

<option value="{{ $commessa->id }}"
{{ old('commessa_id') == $commessa->id ? 'selected' : '' }}>

{{ $commessa->codice }} - {{ $commessa->descrizione }} ({{ $commessa->percentuale }}%)

</option>

@endforeach

</select>

</div>


{{-- OPERATORE --}}
@if(auth()->user()->ruolo === 'admin')

<div class="mb-4">

<label class="block text-gray-300 mb-1">
Operatore
</label>

<select name="user_id"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2"
required>

<option value="">Seleziona operatore</option>

@foreach($operai as $operaio)

<option value="{{ $operaio->id }}"
{{ old('user_id') == $operaio->id ? 'selected' : '' }}>

{{ $operaio->name }}

</option>

@endforeach

</select>

</div>

@else

<input type="hidden" name="user_id" value="{{ auth()->id() }}">

@endif


{{-- TIPO --}}
<div class="mb-4">

<label class="block text-gray-300 mb-1">
Tipo
</label>

<select name="tipo_id"
id="tipoSelect"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2"
required>

<option value="">Seleziona prima una commessa</option>

</select>

</div>


{{-- PEZZI --}}
<div class="mb-4">

<label class="block text-gray-300 mb-1">
Pezzi Prodotti
</label>

<input type="number"
name="pezzi_prodotti"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2"
min="1"
value="{{ old('pezzi_prodotti') }}"
required>

</div>


{{-- ORE --}}
<div class="mb-4">

<label class="block text-gray-300 mb-1">
Ore Impiegate
</label>

<input type="number"
name="ore_impiegate"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2"
min="1"
value="{{ old('ore_impiegate') }}"
required>

</div>


{{-- NOTE --}}
<div class="mb-6">

<label class="block text-gray-300 mb-1">
Note
</label>

<textarea name="note"
rows="3"
class="w-full bg-gray-900 border border-gray-700 text-white rounded px-3 py-2">{{ old('note') }}</textarea>

</div>


<button type="submit"
class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">

Registra Produzione

</button>

</form>

</div>

</div>



<script>

const destCommessa = document.getElementById('dest_commessa')
const destMagazzino = document.getElementById('dest_magazzino')
const commessaField = document.getElementById('commessaField')
const tipoSelect = document.getElementById('tipoSelect')
const commessaSelect = document.getElementById('commessaSelect')

function aggiornaDestinazione(){

if(destMagazzino.checked){

commessaField.style.display = 'none'

tipoSelect.innerHTML = '<option>Caricamento...</option>'

fetch('/tipi')
.then(response => response.json())
.then(data => {

tipoSelect.innerHTML = '<option value="">Seleziona tipo</option>'

data.forEach(tipo => {

let option = document.createElement('option')
option.value = tipo.id
option.text = tipo.nome

tipoSelect.appendChild(option)

})

})

}

else{

commessaField.style.display = 'block'
tipoSelect.innerHTML = '<option value="">Seleziona prima una commessa</option>'

}

}

destCommessa.addEventListener('change', aggiornaDestinazione)
destMagazzino.addEventListener('change', aggiornaDestinazione)

aggiornaDestinazione()



commessaSelect.addEventListener('change', function(){

let commessaId = this.value

if(!commessaId) return

tipoSelect.innerHTML = '<option>Caricamento...</option>'

fetch('/commesse/' + commessaId + '/tipi')

.then(response => response.json())

.then(data => {

tipoSelect.innerHTML = '<option value="">Seleziona tipo</option>'

data.forEach(tipo => {

let option = document.createElement('option')
option.value = tipo.id
option.text = tipo.nome

tipoSelect.appendChild(option)

})

})

})

</script>


@endsection

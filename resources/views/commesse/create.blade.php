@extends('layouts.app')

@section('header')
<h2 class="text-2xl font-semibold text-gray-200">
    Nuova Commessa
</h2>
@endsection

@section('content')

<div class="max-w-4xl mx-auto bg-slate-800 p-8 rounded-2xl shadow-lg">

<form action="{{ route('commesse.store') }}" method="POST" class="space-y-6">
@csrf

{{-- Codice --}}
<div>
<label class="block text-sm font-medium text-slate-300 mb-1">
Codice
</label>
<input type="text"
name="codice"
required
class="w-full rounded-lg bg-slate-900 border border-slate-700 text-white px-4 py-2">
</div>

{{-- Descrizione --}}
<div>
<label class="block text-sm font-medium text-slate-300 mb-1">
Descrizione
</label>
<input type="text"
name="descrizione"
class="w-full rounded-lg bg-slate-900 border border-slate-700 text-white px-4 py-2">
</div>

{{-- Quantità Totale --}}
<div>
<label class="block text-sm font-medium text-slate-300 mb-1">
Quantità Totale (calcolata)
</label>

<input type="number"
id="quantita_totale"
readonly
class="w-full rounded-lg bg-slate-700 border border-slate-700 text-white px-4 py-2">
</div>

{{-- Data Inizio --}}
<div>
<label class="block text-sm font-medium text-slate-300 mb-1">
Data Inizio
</label>
<input type="date"
name="data_inizio"
required
class="w-full rounded-lg bg-slate-900 border border-slate-700 text-white px-4 py-2">
</div>

{{-- Data Fine --}}
<div>
<label class="block text-sm font-medium text-slate-300 mb-1">
Data Fine Prevista
</label>
<input type="date"
name="data_fine_prevista"
required
class="w-full rounded-lg bg-slate-900 border border-slate-700 text-white px-4 py-2">
</div>

{{-- Tipi --}}
<div>

<label class="block text-sm font-medium text-slate-300 mb-3">
Tipi di lavorazione
</label>

<div id="tipi-container" class="space-y-3">

@foreach($tipi as $tipo)

<div class="flex items-center justify-between bg-slate-900 border border-slate-700 rounded-lg px-4 py-3">

<div class="flex items-center space-x-3">

<input type="checkbox"
name="tipi[]"
value="{{ $tipo->id }}"
class="accent-blue-500">

<span class="text-slate-200">
{{ $tipo->nome }}
</span>

</div>

<input type="number"
name="quantita_tipo[{{ $tipo->id }}]"
class="quantita-input w-32 rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-1"
placeholder="quantità"
min="0">

</div>

@endforeach

</div>

</div>

{{-- Nuovi tipi --}}
<div>

<label class="block text-sm font-medium text-slate-300 mb-1">
Nuovo tipo di lavorazione
</label>

<div class="flex gap-2">

<input type="text"
id="nuovo_tipo_nome"
placeholder="es: saldatura"
class="flex-1 rounded-lg bg-slate-900 border border-slate-700 text-white px-4 py-2">

<button type="button"
onclick="aggiungiTipo()"
class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
+
</button>

</div>

</div>

<div>
<button type="submit"
class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
Crea Commessa
</button>
</div>

</form>

</div>

<script>

function aggiornaTotale(){

let totale = 0;

document.querySelectorAll(".quantita-input").forEach(input => {

let valore = parseInt(input.value) || 0;

totale += valore;

});

document.getElementById("quantita_totale").value = totale;

}

document.addEventListener("input", function(e){

if(e.target.classList.contains("quantita-input")){
aggiornaTotale();
}

});

function aggiungiTipo(){

let nome = document.getElementById("nuovo_tipo_nome").value.trim();

if(nome === "") return;

let container = document.getElementById("tipi-container");

let html = `
<div class="flex items-center justify-between bg-slate-900 border border-slate-700 rounded-lg px-4 py-3">

<div class="flex items-center space-x-3">

<input type="checkbox"
checked
disabled
class="accent-blue-500">

<span class="text-slate-200">${nome}</span>

<input type="hidden" name="nuovi_tipi[]" value="${nome}">

</div>

<input type="number"
name="quantita_nuovi_tipi[]"
class="quantita-input w-32 rounded-lg bg-slate-800 border border-slate-600 text-white px-3 py-1"
placeholder="quantità"
min="0">

</div>
`;

container.insertAdjacentHTML("beforeend", html);

document.getElementById("nuovo_tipo_nome").value = "";

}

</script>

@endsection

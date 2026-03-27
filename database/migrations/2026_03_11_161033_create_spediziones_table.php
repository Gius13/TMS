<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spedizioni', function (Blueprint $table) {
            $table->id();
            $table->date('data');

            // L'articolo spedito
            $table->foreignId('tipo_id')->constrained('tipi')->onDelete('cascade');

            // Opzionale: se la spedizione è legata a una commessa specifica
            $table->foreignId('commessa_id')->nullable()->constrained('commesse')->onDelete('cascade');

            // Destinatario della merce
            $table->string('cliente');

            // Dati della merce in uscita
            $table->integer('pedane_spedite');
            $table->integer('pezzi_per_pedana');

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spedizioni');
    }
};

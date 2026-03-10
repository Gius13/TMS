<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commessa_tipo', function (Blueprint $table) {

            $table->id();

            $table->foreignId('commessa_id')
                  ->constrained('commesse') // 👈 QUI la correzione
                  ->onDelete('cascade');

            $table->foreignId('tipo_id')
                  ->constrained('tipi') // tabella tipos
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commessa_tipo');
    }
};

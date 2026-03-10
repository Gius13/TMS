<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('produzioni', function (Blueprint $table) {

            $table->id();

            $table->date('data');
            $table->integer('pezzi_prodotti');
            $table->text('note')->nullable();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('commessa_id')
                ->nullable()           // ← QUESTO È IL FIX
                ->constrained('commesse')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produzioni');
    }

};

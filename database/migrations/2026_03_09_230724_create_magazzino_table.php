<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magazzino', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tipo_id')
                  ->constrained('tipi')
                  ->cascadeOnDelete();

            $table->integer('quantita')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magazzino');
    }
};

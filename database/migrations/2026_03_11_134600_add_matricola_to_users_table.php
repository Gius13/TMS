<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Esegue la migrazione aggiungendo la colonna.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rimosso ->after('email') per evitare il crash.
            // Laravel la aggiungerà in automatico alla fine della tabella.
            $table->string('matricola')->nullable()->unique();
        });
    }

    /**
     * Annulla la migrazione rimuovendo la colonna.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('matricola');
        });
    }
};

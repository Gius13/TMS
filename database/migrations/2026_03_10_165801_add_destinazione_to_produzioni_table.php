<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            // Aggiungiamo la colonna destinazione dopo l'ID
            $table->string('destinazione')->default('commessa')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            $table->dropColumn('destinazione');
        });
    }
};

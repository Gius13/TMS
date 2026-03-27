<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            // 'pezzo' (default) o 'pedana'
            $table->string('tipo_unita')->default('pezzo')->after('tipo_id');
            // Se è una pedana, quanti pezzi ci sono dentro?
            $table->integer('pezzi_per_pedana')->nullable()->after('pezzi_prodotti');
            // Assicuriamoci che commessa_id possa essere null
            $table->unsignedBigInteger('commessa_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            $table->dropColumn(['tipo_unita', 'pezzi_per_pedana']);
        });
    }
};

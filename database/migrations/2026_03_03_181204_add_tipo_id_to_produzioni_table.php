<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {

            $table->foreignId('tipo_id')
                  ->after('commessa_id')
                  ->constrained('tipi') // ✅ SPECIFICATO
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {

            $table->dropForeign(['tipo_id']);
            $table->dropColumn('tipo_id');
        });
    }
};

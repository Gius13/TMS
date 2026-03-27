<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commessa_tipo', function (Blueprint $table) {
            $table->integer('quantita')->default(0)->after('tipo_id');
        });
    }

    public function down(): void
    {
        Schema::table('commessa_tipo', function (Blueprint $table) {
            $table->dropColumn('quantita');
        });
    }
};

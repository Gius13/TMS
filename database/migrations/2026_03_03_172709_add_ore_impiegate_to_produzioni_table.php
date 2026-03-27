<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            $table->decimal('ore_impiegate', 5, 2)->after('pezzi_prodotti');
        });
    }

    public function down(): void
    {
        Schema::table('produzioni', function (Blueprint $table) {
            $table->dropColumn('ore_impiegate');
        });
    }
};

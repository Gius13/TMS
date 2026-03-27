<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Non creiamo nessuna tabella perché usiamo il calcolo dinamico nel Controller
    }

    public function down(): void
    {
        // Nulla da eliminare
    }
};

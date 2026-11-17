<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Mettre à jour les anciennes données 'resto' en 'hors_stock'
        DB::table('factures')->where('fa_origine', 'resto')->update(['fa_origine' => 'hors_stock']);

        // 2. Modifier la colonne pour restreindre les valeurs
        Schema::table('factures', function (Blueprint $table) {
            // On passe de string à enum
            $table->enum('fa_origine', ['classique', 'hors_stock', 'mixte'])->default('classique')->change();
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            // On revient à une simple string
            $table->string('fa_origine')->default('classique')->change();
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encaissement_fournisseurs', function (Blueprint $table) {
            $table->id();
            // Clé étrangère vers le fournisseur
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->onDelete('cascade');
            
            // Montant de l'encaissement
            $table->decimal('enc_montant', 10, 2); 
            
            // Méthode de paiement (Espèce, Bankily, etc.)
            $table->string('enc_type_p', 191)->default('0'); 
            
            // Date de l'opération
            $table->date('enc_date');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encaissement_fournisseurs');
    }
};
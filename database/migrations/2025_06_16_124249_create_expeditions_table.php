<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expeditions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->decimal('poids', 8, 2); // en kg
            $table->decimal('prix', 10, 2);
            $table->string('adresse_depart');
            $table->string('adresse_arrivee');
            $table->date('date_expedition');
            $table->enum('statut', ['en_attente', 'en_cours', 'livrée', 'annulée']);
            
            // Clés étrangères 
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('voyage_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('mode_paiement_id')->constrained()->onDelete('restrict');
            $table->foreignId('bus_id')->nullable()->constrained()->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expeditions');
    }
};

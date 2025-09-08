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
       Schema::create('buses', function (Blueprint $table) { 
            $table->id();
            $table->string('marque'); // Ex: Mercedes, Toyota, etc.
            $table->integer('capacite'); // Nombre de places
            $table->string('immatriculation')->unique();
            $table->decimal('latitude', 10, 8)->nullable(); // Remplace point()
            $table->decimal('longitude', 11, 8)->nullable();
            //$table->enum('statut', ['disponible', 'en_entretien', 'hors_service'])->default('disponible');
            
            // Clés étrangères
            $table->foreignId('agence_id')->constrained()->onDelete('cascade');
            $table->foreignId('categorie_id')->constrained()->onDelete('restrict');
            $table->foreignId('chauffeur_id')->nullable()->constrained()->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};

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
        Schema::create('voyages', function (Blueprint $table) {
    $table->id();
    $table->string('no_ticket')->unique(); // Numéro de ticket unique
    $table->dateTime('date_depart');
    $table->string('ville_depart');
    $table->string('ville_arrivee');
    $table->dateTime('date_reservation');
    //$table->decimal('prix', 10, 2); // Prix du voyage
    
    // Clés étrangères
    $table->foreignId('bus_id')->constrained();
    $table->foreignId('chauffeur_id')->constrained();
    $table->foreignId('client_id')->constrained();
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voyages');
    }
};

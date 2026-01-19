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
    Schema::create('exports', function (Blueprint $table) {
        $table->id();
        $table->string('type');    // livres, utilisateurs, reservations, statistiques
        $table->string('format');  // excel, pdf, csv, json
        $table->string('filtres')->nullable(); // Tous, Actifs, Mois dernier...
        $table->timestamps();      // created_at = date de l'export
    });
}




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exports');
    }
};

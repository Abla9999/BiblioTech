<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('auteur');
            $table->text('description')->nullable();
            $table->date('date_publication');
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('cascade');
            $table->boolean('disponible')->default(true);
            $table->string('isbn')->unique()->nullable();
            $table->integer('quantite_total')->default(1);
            $table->integer('quantite_disponible')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
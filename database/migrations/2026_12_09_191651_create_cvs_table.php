<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table cvs : le CV déposé par l'étudiant pour un poste, et l'analyse faite par l'IA.
     */
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();   // l'étudiant
            $table->foreignId('poste_id')->constrained('postes');             // le poste choisi
            $table->string('fichier');                                        // chemin du PDF
            $table->json('analyse')->nullable();                              // résultat de l'IA
            $table->unsignedTinyInteger('score_cv')->default(0);              // de 0 à 100
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};

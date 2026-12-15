<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table postes : les postes que l'étudiant peut viser (ex : Développeur Front-end).
     */
    public function up(): void
    {
        Schema::create('postes', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->unique();            // ex : "Développeur Front-end"
            $table->text('description')->nullable();       // phrase qui explique le poste
            $table->json('competences');                   // ex : ["HTML", "CSS", "JavaScript"]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postes');
    }
};

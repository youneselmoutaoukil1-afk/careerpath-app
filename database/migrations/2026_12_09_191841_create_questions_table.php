<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table questions : les questions d'un test (générées par l'IA) et la réponse de l'étudiant.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained()->cascadeOnDelete();   // le test
            $table->string('competence');                         // ex : "JavaScript"
            $table->text('enonce');                               // la question
            $table->json('choix');                                // les 4 réponses proposées
            $table->unsignedTinyInteger('bonne_reponse');         // 0, 1, 2 ou 3
            $table->text('explication')->nullable();              // pourquoi c'est la bonne réponse
            $table->unsignedTinyInteger('reponse_etudiant')->nullable();   // null = pas répondu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};

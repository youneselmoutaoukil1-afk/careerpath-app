<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table tests : un QCM passé par l'étudiant, avec sa note et les recommandations.
     */
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();   // l'étudiant
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();     // le CV utilisé
            $table->foreignId('poste_id')->constrained('postes');             // le poste testé
            $table->boolean('training')->default(false);       // true = test sur les points faibles
            $table->string('statut')->default('en_cours');     // "en_cours" ou "termine"
            $table->decimal('note', 4, 2)->nullable();         // note sur 20
            $table->unsignedTinyInteger('score_test')->nullable();    // % de bonnes réponses
            $table->unsignedTinyInteger('score_global')->nullable();  // 40 % CV + 60 % test
            $table->json('recommandations')->nullable();       // points forts, points faibles, conseils
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();
            $table->foreignId('poste_id')->constrained('postes');
            $table->boolean('training')->default(false);
            $table->string('statut')->default('en_cours');
            $table->decimal('note', 4, 2)->nullable();
            $table->unsignedTinyInteger('score_test')->nullable();
            $table->unsignedTinyInteger('score_global')->nullable();
            $table->json('recommandations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banque_questions', function (Blueprint $table) {
            $table->id();
            $table->string('competence');
            $table->text('enonce');
            $table->json('choix');
            $table->unsignedTinyInteger('bonne_reponse');
            $table->text('explication')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banque_questions');
    }
};

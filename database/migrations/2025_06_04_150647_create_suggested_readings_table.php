<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suggested_readings', function (Blueprint $table) {
            $table->id();

            // Relation avec l'utilisateur
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Relation avec un sujet (optionnel si tu veux lier à une autre table)
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');

            // Sujet textuel pour garder une trace même si subject_id n’existe plus
            $table->string('subject')->nullable();

            // Infos principales de la suggestion
            $table->string('title');
            $table->string('link');
            $table->text('snippet')->nullable();

            // Statut de lecture (par défaut non consulté)
            $table->boolean('visited')->default(false);

            // Pour stocker des données supplémentaires (auteurs, score, source API, etc.)
            $table->json('meta')->nullable();

            $table->timestamps();

            // Index pour accélérer les recherches
            $table->index(['user_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suggested_readings');
    }
};

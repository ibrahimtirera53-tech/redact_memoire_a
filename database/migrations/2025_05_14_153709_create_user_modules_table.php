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
        Schema::create('user_modules', function (Blueprint $table) {
            $table->id();

            // Lien vers l'utilisateur
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Nom du module (ex: 'introduction', 'recherche', etc.)
            $table->string('module');

            // Progression en pourcentage (0-100)
            $table->unsignedInteger('progress')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_modules');
    }
};

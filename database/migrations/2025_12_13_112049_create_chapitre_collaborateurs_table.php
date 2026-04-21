<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('chapitre_collaborateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapitre_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // collaborateur
            $table->foreignId('added_by')->constrained('users'); // auteur
            $table->enum('permission', ['read', 'comment', 'edit'])->default('read');
            $table->timestamps();

            $table->unique(['chapitre_id', 'user_id']); // pas de doublon
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapitre_collaborateurs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partage_groupes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('memoire_id');
            $table->unsignedBigInteger('owner_id'); // auteur principal
            $table->unsignedBigInteger('collaborator_id'); // membre ajouté
            $table->timestamps();

            // Relations
            $table->foreign('memoire_id')->references('id')->on('memoires')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('collaborator_id')->references('id')->on('users')->onDelete('cascade');

            // Un collaborateur ne peut être ajouté qu’une seule fois par auteur
            $table->unique(['memoire_id', 'owner_id', 'collaborator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partage_groupes');
    }
};


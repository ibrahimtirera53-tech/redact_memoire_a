<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chapitre_shares', function (Blueprint $table) {
            $table->id();

            // ID du chapitre partagé
            $table->foreignId('chapitre_id')->constrained('chapitres')->onDelete('cascade');

            // L’utilisateur qui partage (expéditeur)
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');

            // L’utilisateur qui reçoit (destinataire)
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');

            // Permissions : read, write
            $table->enum('permission', ['read', 'write'])->default('read');

            // Message optionnel joint au partage
            $table->text('message')->nullable();

            // Statut : en attente / accepté / refusé
            $table->enum('status', ['pending', 'accepted', 'refused'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chapitre_shares');
    }
};

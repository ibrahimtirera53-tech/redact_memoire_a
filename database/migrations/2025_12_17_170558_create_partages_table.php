<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('partage_chapitres', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chapitre_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();

            $table->enum('permission', ['read', 'comment', 'edit'])->default('read');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            $table->timestamps();

            $table->unique(['chapitre_id', 'receiver_id']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('partage_chapitres');
    }
};

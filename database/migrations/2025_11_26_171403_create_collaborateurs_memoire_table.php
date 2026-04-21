<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('collaborateurs_memoire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoire_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role', ['auteur', 'collaborateur'])->default('collaborateur');
            $table->timestamps();

            $table->unique(['memoire_id', 'user_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('collaborateurs_memoire');
    }
};

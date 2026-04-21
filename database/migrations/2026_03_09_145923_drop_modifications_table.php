<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::dropIfExists('modifications');
    }

    public function down(): void {
        // si besoin, recréer la table
        Schema::create('modifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chapitre_id');
            $table->unsignedBigInteger('user_id');
            $table->text('contenu');
            $table->string('type');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }
};

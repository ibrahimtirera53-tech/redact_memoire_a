<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presence_collaborations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chapitre_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['offline', 'online', 'reading', 'editing'])->default('offline');
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();

            $table->foreign('chapitre_id')->references('id')->on('chapitres')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['chapitre_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presence_collaborations');
    }
};

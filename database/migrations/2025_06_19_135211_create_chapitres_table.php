<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('chapitres', function (Blueprint $table) {
    $table->id();
    $table->foreignId('memoire_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('parent_id')->nullable()->constrained('chapitres')->onDelete('cascade');
    $table->foreignId('shared_with')->nullable()->constrained('users')->onDelete('set null');
    $table->string('titre');
    $table->longText('contenu')->nullable();
    $table->enum('permissions', ['lecture', 'modification'])->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('chapitres');
    }
};

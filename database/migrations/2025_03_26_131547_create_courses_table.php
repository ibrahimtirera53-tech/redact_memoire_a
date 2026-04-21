<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre du cours
            $table->string('slug')->unique(); // Slug pour URL
            $table->text('description')->nullable(); // Description facultative
            $table->enum('type', ['pdf', 'video']); // Type : PDF ou Vidéo
            $table->string('file_path'); // Chemin vers le fichier
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};

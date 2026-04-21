<?php

// database/migrations/xxxx_xx_xx_create_fiches_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('fiches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // expéditeur
            $table->unsignedBigInteger('destinataire_id'); // destinataire
            $table->string('nom_fichier'); // nom original
            $table->string('chemin'); // chemin dans storage
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('destinataire_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fiches');
    }
};

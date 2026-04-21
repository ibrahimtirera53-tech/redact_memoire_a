<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollaborateurUserTable extends Migration
{
    public function up()
    {
        Schema::create('collaborateur_user', function (Blueprint $table) {
            $table->id();

            // Le mémoire concerné
            $table->unsignedBigInteger('memoire_id');

            // Le collaborateur ajouté
            $table->unsignedBigInteger('user_id');

            // Optionnel : rôle dans le groupe
            $table->enum('role', ['auteur', 'collaborateur'])
                  ->default('collaborateur');

            $table->timestamps();

            $table->foreign('memoire_id')->references('id')->on('memoires')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('collaborateur_user');
    }
}

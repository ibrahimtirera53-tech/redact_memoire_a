<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    public function up()
{
    Schema::create('questions', function (Blueprint $table) {
        $table->id();
        $table->text('texte'); // <= ajoute ceci s’il manque
        $table->json('choix'); // <= pour les options A, B, C...
        $table->string('bonne_reponse', 1); // A, B, C ou D
        $table->timestamps();
    });
}


    public function down()
    {
        Schema::dropIfExists('questions');
    }
}

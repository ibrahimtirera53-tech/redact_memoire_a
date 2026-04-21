<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChapitreCommentsTable extends Migration
{
    public function up()
    {
        Schema::create('chapitre_comments', function (Blueprint $table) {
            $table->id();

            // chapitre concerné
            $table->unsignedBigInteger('chapitre_id');

            // lien optionnel avec un partage
            $table->unsignedBigInteger('share_id')->nullable();

            // utilisateur (auteur du commentaire)
            $table->unsignedBigInteger('user_id');

            // texte du commentaire
            $table->text('contenu')->nullable();

            // fichier audio (optionnel)
            $table->string('audio')->nullable();

            // pièce jointe optionnelle
            $table->string('attachment')->nullable();

            // pour répondre à un commentaire
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->timestamps();

            // Relations
            $table->foreign('chapitre_id')->references('id')->on('chapitres')->onDelete('cascade');
            $table->foreign('share_id')->references('id')->on('chapitre_shares')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('parent_id')->references('id')->on('chapitre_comments')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('chapitre_comments');
    }
}

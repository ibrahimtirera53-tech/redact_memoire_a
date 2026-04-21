<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('memoires', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('titre');
        $table->string('filiere');
        $table->date('date_soutenance')->nullable();
        $table->string('theme')->nullable();
        $table->string('encadreur')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
    });



        // Ajout de la colonne memoire_id dans la table users
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('memoire_id')->nullable()->after('statut');

            $table->foreign('memoire_id')->references('id')->on('memoires')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer la clé étrangère et la colonne memoire_id de la table users
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['memoire_id']);
            $table->dropColumn('memoire_id');
        });

        // Supprimer la table memoires
        Schema::dropIfExists('memoires');
    }
};

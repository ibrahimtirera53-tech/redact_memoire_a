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
        // 1. Donner une valeur provisoire aux anciennes lignes
        DB::table('memoires')->whereNull('filiere')->update([
            'filiere' => 'A spécifier'
        ]);

        // 2. Rendre le champ obligatoire (NOT NULL)
        Schema::table('memoires', function (Blueprint $table) {
            $table->string('filiere')->nullable(false)->change();
        });
    }



    /**
     * Reverse the migrations.
     */
        public function down()
        {
            Schema::table('memoires', function (Blueprint $table) {
                $table->string('filiere')->nullable()->change();
            });
        }

};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Donner une valeur provisoire aux anciennes lignes
        DB::table('memoires')->whereNull('filiere')->update([
            'filiere' => 'A spécifier'
        ]);

        // Rendre filière obligatoire
        Schema::table('memoires', function (Blueprint $table) {
            $table->string('filiere')->nullable(false)->change();
        });
    }

    public function down()
    {
        Schema::table('memoires', function (Blueprint $table) {
            $table->string('filiere')->nullable()->change();
        });
    }
};

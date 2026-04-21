<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (!Schema::hasColumn('users', 'statut')) {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('statut', ['etudiant', 'encadrant'])
                  ->default('etudiant')
                  ->after('password');
        });
    }
}


public function down(): void
{
    if (Schema::hasColumn('users', 'statut')) {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
}

};

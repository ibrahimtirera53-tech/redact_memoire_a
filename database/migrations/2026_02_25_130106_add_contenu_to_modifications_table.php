<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('modifications', function (Blueprint $table) {
        $table->longText('contenu')->after('user_id');
    });
}

public function down()
{
    Schema::table('modifications', function (Blueprint $table) {
        $table->dropColumn('contenu');
    });
}
};

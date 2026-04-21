<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('revisions', function (Blueprint $table) {

        if (!Schema::hasColumn('revisions', 'start')) {
            $table->integer('start')->nullable();
        }

        if (!Schema::hasColumn('revisions', 'end')) {
            $table->integer('end')->nullable();
        }

        if (!Schema::hasColumn('revisions', 'type')) {
            $table->string('type')->default('add');
        }

        if (!Schema::hasColumn('revisions', 'status')) {
            $table->string('status')->default('pending');
        }


        $table->longText('diff')->nullable();
        $table->longText('old')->nullable();
        $table->longText('new')->nullable();        

        $table->integer('start')->nullable();
        $table->integer('end')->nullable();
    });
}

    public function down()
    {
        Schema::table('revisions', function (Blueprint $table) {
            $table->dropColumn(['start', 'end', 'type', 'status']);
        });
    }
};

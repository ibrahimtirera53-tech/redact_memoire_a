<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('modifications', 'position')) {
            Schema::table('modifications', function (Blueprint $table) {
                $table->integer('position')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::table('modifications', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};




<?php

// database/migrations/xxxx_xx_xx_create_streaks_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStreaksTable extends Migration
{
    public function up()
    {
        Schema::create('streaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('current_streak')->default(0);
            $table->date('last_active_date')->nullable();
            $table->integer('longest_streak')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('streaks');
    }
}

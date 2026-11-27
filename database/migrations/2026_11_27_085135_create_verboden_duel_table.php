<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('verboden_duel', function (Blueprint $table) {
            $table->increments('team_1_id');
            $table->foreign('team_1_id')->references('id')->on('team');
            $table->increments('team_2_id');
            $table->foreign('team_2_id')->references('id')->on('team');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verboden_duel');
    }
};

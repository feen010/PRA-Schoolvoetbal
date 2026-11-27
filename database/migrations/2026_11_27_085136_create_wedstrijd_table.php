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

        Schema::create('wedstrijd', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('poule_id');
            $table->foreign('poule_id')->references('id')->on('poule');
            $table->unsignedInteger('thuisteam_id');
            $table->foreign('thuisteam_id')->references('id')->on('team');
            $table->unsignedInteger('uitteam_id');
            $table->foreign('uitteam_id')->references('id')->on('team');
            $table->unsignedInteger('scheidsrechter_id')->nullable();
            $table->foreign('scheidsrechter_id')->references('id')->on('scheidsrechter');
            $table->unsignedInteger('veld_id');
            $table->foreign('veld_id')->references('id')->on('veld');
            $table->enum('velddeel', ["heel","helft_a","helft_b","kwart_1","kwart_2","kwart_3","kwart_4"]);
            $table->time('begintijd');
            $table->time('eindtijd');
            $table->unsignedSmallInteger('score_thuis')->nullable();
            $table->unsignedSmallInteger('score_uit')->nullable();
            $table->enum('status', ["gepland","gespeeld","reglementaire_winst_thuis","reglementaire_winst_uit"]);
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wedstrijd');
    }
};

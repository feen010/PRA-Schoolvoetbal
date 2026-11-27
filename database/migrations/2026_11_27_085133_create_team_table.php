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

        Schema::create('team', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('school_id');
            $table->foreign('school_id')->references('id')->on('school');
            $table->unsignedInteger('categorie_id');
            $table->foreign('categorie_id')->references('id')->on('categorie');
            $table->unsignedInteger('poule_id')->nullable();
            $table->foreign('poule_id')->references('id')->on('poule');
            $table->string('naam', 150);
            $table->unsignedTinyInteger('aantal_spelers');
            $table->string('contactnaam', 150);
            $table->string('contactemail', 254);
            $table->string('telefoonnummer', 32)->nullable();
            $table->date('inschrijfdatum');
            $table->boolean('afwezig');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team');
    }
};

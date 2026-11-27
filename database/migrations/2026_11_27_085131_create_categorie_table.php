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

        Schema::create('categorie', function (Blueprint $table) {
            $table->increments('id');
            $table->string('naam', 100)->unique();
            $table->unsignedTinyInteger('speeldag');
            $table->unsignedTinyInteger('spelers_per_kant');
            $table->enum('veldgrootte', ["kwart","half","heel"]);
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorie');
    }
};

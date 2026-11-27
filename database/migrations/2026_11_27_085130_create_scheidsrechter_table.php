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

        Schema::create('scheidsrechter', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('school_id')->unique();
            $table->foreign('school_id')->references('id')->on('school');
            $table->unsignedInteger('account_id')->unique();
            $table->foreign('account_id')->references('id')->on('account');
            $table->string('naam', 150);
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheidsrechter');
    }
};

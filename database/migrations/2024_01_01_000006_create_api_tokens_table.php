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
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('UserId');
            $table->string('Naam', 120);
            $table->string('Token_Hash', 255);
            $table->dateTime('Laatste_Gebruikt_Op')->nullable();
            $table->dateTime('Verloopt_Op')->nullable();
            $table->boolean('Is_Ingetrokken')->default(false);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 255)->nullable();
            $table->timestamp('AangemaaktDatum', precision: 6)->useCurrent();
            $table->timestamp('GewijzigdDatum', precision: 6)->useCurrentOnUpdate();
            
            $table->foreign('UserId')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
    }
};

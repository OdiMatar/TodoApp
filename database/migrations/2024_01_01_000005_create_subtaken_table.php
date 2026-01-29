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
        Schema::create('subtaken', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedInteger('TaakId');
            $table->string('Titel', 200);
            $table->string('Omschrijving', 500)->nullable();
            $table->boolean('IsGereed')->default(false);
            $table->dateTime('VoltooidOp')->nullable();
            $table->integer('sortering')->default(0);
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 255)->nullable();
            $table->timestamp('AangemaaktDatum', precision: 6)->useCurrent();
            $table->timestamp('GewijzigdDatum', precision: 6)->useCurrentOnUpdate();
            
            $table->foreign('TaakId')->references('Id')->on('taken')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subtaken');
    }
};

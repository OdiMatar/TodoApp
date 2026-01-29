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
        Schema::create('taken', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('UserId');
            $table->unsignedInteger('CategorieId')->nullable();
            $table->string('Titel', 200);
            $table->string('Omschrijving', 250)->nullable();
            $table->enum('Status', ['todo', 'in_progress', 'done'])->default('todo');
            $table->date('Startdatum')->nullable();
            $table->date('Einddatum')->nullable();
            $table->enum('Prioriteit', ['laag', 'normaal', 'hoog'])->default('normaal');
            $table->dateTime('Verwijderd_op')->nullable();
            $table->boolean('IsActief')->default(true);
            $table->string('Opmerking', 255)->nullable();
            $table->timestamp('AangemaaktDatum', precision: 6)->useCurrent();
            $table->timestamp('GewijzigdDatum', precision: 6)->useCurrentOnUpdate();
            
            $table->foreign('UserId')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('CategorieId')->references('Id')->on('categorieen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taken');
    }
};

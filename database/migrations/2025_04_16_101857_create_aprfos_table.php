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
        Schema::create('aprfos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_fonc');
            $table->unsignedBigInteger('id_prof');
            $table->foreign('id_fonc')->references('id')->on('fonctionnaires')->onDelete('cascade');
            $table->foreign('id_prof')->references('id')->on('profils')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aprfos');
    }
};

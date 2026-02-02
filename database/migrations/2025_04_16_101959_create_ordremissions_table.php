<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void{
    Schema::create('ordremissions', function (Blueprint $table) {
        $table->id();
        $table->string('num_ordre');
        $table->unsignedBigInteger('id_fonctionnaire');
        $table->unsignedBigInteger('id_typemission');
        $table->unsignedBigInteger('id_destination');
        $table->date('date_aller');
        $table->date('date_retour');
        $table->timestamps();

        $table->foreign('id_fonctionnaire')->references('id')->on('fonctionnaires')->onDelete('cascade');
        $table->foreign('id_typemission')->references('id')->on('typemissions')->onDelete('cascade');
        $table->foreign('id_destination')->references('id')->on('destinations')->onDelete('cascade');});
}
    public function down(): void
    {
        Schema::dropIfExists('ordremissions');
    }
};

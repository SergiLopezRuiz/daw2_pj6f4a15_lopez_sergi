<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('principal', function (Blueprint $table) {
            $table->id();
            $table->string('nom_cognoms');
            $table->string('num_llicencia')->unique();
            $table->integer('edat');
            $table->float('pes');
            $table->float('altura');
            $table->date('data_naixement');
            $table->enum('arma', ['Florete', 'Espasa', 'Sabre']);
            $table->enum('categoria', ['Infantil', 'Cadet', 'Junior', 'Senior']);
            $table->string('club');
            $table->integer('ranquing_nacional');
            $table->boolean('actiu');
            $table->integer('punts_federacio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('principal');
    }
};
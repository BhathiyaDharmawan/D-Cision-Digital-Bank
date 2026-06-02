<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabel Kriteria Utama
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kriteria');
            $table->double('bobot_global')->nullable(); 
            $table->timestamps();
        });

        // 2. Tabel Sub-Kriteria
        Schema::create('sub_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriterias')->onDelete('cascade');
            $table->string('nama_sub');
            $table->enum('jenis', ['benefit', 'cost']); 
            $table->double('bobot_local')->nullable(); 
            $table->timestamps();
        });

        // 3. Tabel Alternatif (Bank Digital)
        Schema::create('alternatifs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sub_kriterias');
        Schema::dropIfExists('kriterias');
        Schema::dropIfExists('alternatifs');
    }
};
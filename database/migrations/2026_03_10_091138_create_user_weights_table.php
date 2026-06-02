<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_weights', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke User yang login
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Menghubungkan ke Sub-Kriteria yang dinilai
            $table->foreignId('sub_kriteria_id')->constrained('sub_kriterias')->onDelete('cascade');
            // Nilai bobot hasil perhitungan AHP (Vektor Prioritas)
            $table->double('weight'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_weights');
    }
};
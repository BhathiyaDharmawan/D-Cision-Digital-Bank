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
    Schema::table('kriterias', function (Blueprint $table) {
        // Menambahkan kolom kode_kriteria setelah id
        $table->string('kode_kriteria')->after('id')->nullable();
    });
}

public function down(): void
{
    Schema::table('kriterias', function (Blueprint $table) {
        $table->dropColumn('kode_kriteria');
    });
}
};

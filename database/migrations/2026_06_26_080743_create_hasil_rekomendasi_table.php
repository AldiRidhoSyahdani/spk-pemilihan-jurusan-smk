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
        Schema::create('hasil_rekomendasi', function (Blueprint $table) {

    $table->id('id_hasil');

    $table->foreignId('id_siswa')
          ->constrained('siswa','id_siswa');

    $table->foreignId('id_jurusan')
          ->constrained('jurusan','id_jurusan');

    $table->double('nilai_preferensi');

    $table->integer('ranking');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasi');
    }
};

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
        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');

            $table->string('nama');

            $table->string('nip')->unique();

            $table->enum('jk', [
                'L',
                'P'
            ]);

            $table->string('email')->unique();

            $table->enum('role', [
                'Wali Kelas',
                'Guru BK'
            ]);

            $table->string('username')->unique();

            $table->string('password');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
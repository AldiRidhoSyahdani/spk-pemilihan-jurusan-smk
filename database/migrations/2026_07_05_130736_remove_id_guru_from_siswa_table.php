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
        Schema::table('siswa', function (Blueprint $table) {

            // Hapus foreign key jika ada
            if (Schema::hasColumn('siswa', 'id_guru')) {
                $table->dropForeign(['id_guru']);
                $table->dropColumn('id_guru');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {

            $table->unsignedBigInteger('id_guru')->nullable()->after('id_siswa');

            $table->foreign('id_guru')
                  ->references('id_guru')
                  ->on('guru')
                  ->onDelete('set null');

        });
    }
};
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
        Schema::table('penilaian', function (Blueprint $table) {
            for ($i = 1; $i <= 13; $i++) {
                $table->unsignedTinyInteger("minat_$i")->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            for ($i = 1; $i <= 13; $i++) {
                $table->dropColumn("minat_$i");
            }
        });
    }
};

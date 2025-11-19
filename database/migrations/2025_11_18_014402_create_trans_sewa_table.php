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
        Schema::create('trans_sewa', function (Blueprint $table) {
            $table->bigIncrements('id_sewa');
            $table->unsignedBigInteger('id_titip');
            $table->date('tgl_awal');
            $table->date('tgl_akhir');
            $table->timestamps();

            $table->foreign('id_titip')
                  ->references('id_titip')
                  ->on('trans_titip')
                  ->onDelete('restrict');
        });

        DB::statement('ALTER TABLE trans_sewa ADD CONSTRAINT chk_tgl_akhir_ge_tgl_awal CHECK (tgl_akhir >= tgl_awal)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trans_sewa');
    }
};

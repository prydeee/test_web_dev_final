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
        Schema::create('trans_titip', function (Blueprint $table) {
            $table->bigIncrements('id_titip');
            $table->unsignedBigInteger('id_kendaraan');
            $table->date('tgl_titip')->default(now());
            $table->integer('harga_sewa');
            $table->date('tgl_berakhir')->nullable();
            $table->timestamps();
    
            $table->foreign('id_kendaraan')->references('id_kendaraan')->on('m_kendaraan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trans_titip');
    }
};

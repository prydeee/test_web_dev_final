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
        Schema::create('m_kendaraan', function (Blueprint $table) {
            $table->bigIncrements('id_kendaraan');
            $table->string('merk', 50);
            $table->string('jenis', 30);
            $table->string('nama', 100);
            $table->string('nopol', 15)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_kendaraan');
    }
};

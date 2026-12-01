<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah_provinsis', function (Blueprint $table) {
            $table->string('kode', 10)->primary();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('wilayah_kotas', function (Blueprint $table) {
            $table->string('kode', 10)->primary();
            $table->string('provinsi_kode', 10);
            $table->string('nama', 100);
            $table->timestamps();

            $table->foreign('provinsi_kode')->references('kode')->on('wilayah_provinsis')->onDelete('cascade');
            $table->index('provinsi_kode', 'idx_kota_prov');
        });

        Schema::create('wilayah_kecamatans', function (Blueprint $table) {
            $table->string('kode', 10)->primary();
            $table->string('kota_kode', 10);
            $table->string('nama', 100);
            $table->timestamps();

            $table->foreign('kota_kode')->references('kode')->on('wilayah_kotas')->onDelete('cascade');
            $table->index('kota_kode', 'idx_kec_kota');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah_kecamatans');
        Schema::dropIfExists('wilayah_kotas');
        Schema::dropIfExists('wilayah_provinsis');
    }
};

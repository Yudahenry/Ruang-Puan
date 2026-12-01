<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instansis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('nama', 150);
            $table->enum('jenis', ['unit_ppa', 'uptd_ppa', 'dinas_pppa', 'lbh', 'rumah_sakit', 'lainnya'])->default('unit_ppa');
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 50)->nullable();
            $table->string('email_kontak', 150)->nullable();
            $table->string('jam_layanan', 100)->nullable();
            $table->string('nama_pic', 150)->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            $table->index('status_verifikasi', 'idx_instansi_status');
            $table->index('jenis', 'idx_instansi_jenis');
        });

        Schema::create('instansi_wilayah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instansi_id')->constrained('instansis')->onDelete('cascade');
            $table->enum('level', ['kota', 'kecamatan']);
            $table->string('wilayah_kode', 20);
            $table->timestamps();

            $table->index(['level', 'wilayah_kode'], 'idx_instansi_wilayah_lookup');
            $table->unique(['instansi_id', 'level', 'wilayah_kode'], 'uniq_instansi_level_wilayah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instansi_wilayah');
        Schema::dropIfExists('instansis');
    }
};

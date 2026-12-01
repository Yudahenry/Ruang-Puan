<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporans')->onDelete('cascade');
            $table->foreignId('instansi_id')->constrained('instansis')->onDelete('cascade');
            $table->foreignId('diteruskan_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak',
                'ditangani',
                'menunggu_verifikasi',
                'selesai'
            ])->default('menunggu');
            $table->timestamp('diterima_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamp('batas_respons_at')->nullable();
            $table->text('catatan_instansi')->nullable();
            $table->text('alasan_tolak')->nullable();
            $table->timestamps();

            $table->index(['instansi_id', 'status'], 'idx_penugasan_instansi_status');
            $table->index(['laporan_id', 'status'], 'idx_penugasan_laporan_status');
            $table->index('batas_respons_at', 'idx_penugasan_batas_respons');
        });

        Schema::create('bukti_penanganans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasan_laporans')->onDelete('cascade');
            $table->string('file_path', 255);
            $table->string('nama_asli', 255);
            $table->text('keterangan')->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['penugasan_id', 'status_verifikasi'], 'idx_bukti_penugasan_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_penanganans');
        Schema::dropIfExists('penugasan_laporans');
    }
};

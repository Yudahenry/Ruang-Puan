<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rencana Pemetaan Status Lama ke Status Baru:
     * - Nilai enum lama dipertahankan sepenuhnya agar data historis tetap utuh dan valid.
     * - Status baru ditambahkan: 'diteruskan', 'diterima_instansi', 'ditangani', 'menunggu_verifikasi', 'ditolak'.
     * - Hubungan status lama -> status baru:
     *   - 'diproses' secara semantik setara dengan 'ditangani'
     *   - 'diteruskan_ke_lembaga' secara semantik setara dengan 'diteruskan'
     *   - 'ditutup' secara semantik setara dengan 'selesai' / 'ditolak'
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE laporans MODIFY COLUMN status ENUM(
                'diterima',
                'diverifikasi',
                'diproses',
                'diteruskan_ke_lembaga',
                'diteruskan',
                'diterima_instansi',
                'ditangani',
                'menunggu_verifikasi',
                'selesai',
                'ditolak',
                'ditutup'
            ) NOT NULL DEFAULT 'diterima'");
        } else {
            Schema::table('laporans', function (Blueprint $table) {
                $table->string('status', 30)->default('diterima')->change();
            });
        }

        Schema::table('laporans', function (Blueprint $table) {
            $table->string('provinsi_kode', 10)->nullable()->after('lokasi_kejadian');
            $table->string('kota_kode', 10)->nullable()->after('provinsi_kode');
            $table->string('kecamatan_kode', 10)->nullable()->after('kota_kode');
            $table->text('alamat_detail')->nullable()->after('kecamatan_kode');

            $table->index(['provinsi_kode', 'kota_kode', 'kecamatan_kode'], 'idx_laporan_wilayah');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropIndex('idx_laporan_wilayah');
            $table->dropColumn(['provinsi_kode', 'kota_kode', 'kecamatan_kode', 'alamat_detail']);
        });

        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE laporans MODIFY COLUMN status ENUM(
                'diterima',
                'diverifikasi',
                'diproses',
                'diteruskan_ke_lembaga',
                'selesai',
                'ditutup'
            ) NOT NULL DEFAULT 'diterima'");
        }
    }
};

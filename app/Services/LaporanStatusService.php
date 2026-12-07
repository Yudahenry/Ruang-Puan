<?php

namespace App\Services;

use App\Models\BuktiPenanganan;
use App\Models\Instansi;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\PenugasanLaporan;
use App\Models\TanggapanLaporan;
use App\Models\User;
use App\Notifications\BuktiDisetujui;
use App\Notifications\BuktiDitolak;
use App\Notifications\BuktiMenungguVerifikasi;
use App\Notifications\LaporanDiteruskanKeInstansi;
use App\Notifications\LaporanStatusBerubah;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LaporanStatusService
{
    /**
     * 1. Admin meneruskan laporan ke instansi tujuan.
     * Status Laporan: diverifikasi / diterima -> diteruskan
     * Status Penugasan: menunggu
     */
    public function teruskanKeInstansi(
        Laporan $laporan,
        Instansi $instansi,
        User $admin,
        ?int $batasResponsJam = null,
        ?string $catatan = null
    ): PenugasanLaporan {
        if (!in_array($laporan->status, ['diterima', 'diverifikasi', 'diteruskan', 'ditolak_instansi'], true)) {
            throw new InvalidArgumentException("Laporan berstatus '{$laporan->status}' tidak dapat diteruskan ke instansi.");
        }

        if (!$instansi->isAktif()) {
            throw new InvalidArgumentException("Instansi '{$instansi->nama}' sedang tidak aktif.");
        }

        if (PenugasanLaporan::jumlahInstansiMenolak($laporan->id) >= PenugasanLaporan::BATAS_PENOLAKAN
            && PenugasanLaporan::where('laporan_id', $laporan->id)->where('instansi_id', $instansi->id)->where('status', 'ditolak')->exists()) {
            throw new InvalidArgumentException("Instansi '{$instansi->nama}' sudah pernah menolak laporan ini. Pilih instansi lain.");
        }

        return DB::transaction(function () use ($laporan, $instansi, $admin, $batasResponsJam, $catatan) {
            $jamBatas = $batasResponsJam ?? (int) config('instansi.batas_respons_jam', 48);
            $batasResponsAt = now()->addHours($jamBatas);

            // Buat entri penugasan baru
            $penugasan = PenugasanLaporan::create([
                'laporan_id'       => $laporan->id,
                'instansi_id'      => $instansi->id,
                'diteruskan_oleh'  => $admin->id,
                'status'           => 'menunggu',
                'batas_respons_at' => $batasResponsAt,
                'catatan_instansi' => $catatan,
            ]);

            // Sinkronisasi status Laporan
            $laporan->update([
                'status'         => 'diteruskan',
                'ditangani_oleh' => $admin->admin?->id ?? $laporan->ditangani_oleh,
            ]);

            // Catat tanggapan timeline laporan
            TanggapanLaporan::create([
                'laporan_id'              => $laporan->id,
                'admin_id'                => $admin->admin?->id ?? 1,
                'isi_tanggapan'           => "Laporan diteruskan oleh Admin ke {$instansi->nama} untuk penanganan langsung." . ($catatan ? " Catatan: {$catatan}" : ''),
                'status_laporan_saat_itu' => 'diteruskan',
                'created_at'              => now(),
            ]);

            // Catat ke log_aktivitas
            LogAktivitas::catat(
                'laporan_diteruskan',
                "Laporan #{$laporan->kode_pelacakan} diteruskan ke instansi {$instansi->nama}",
                $admin->id
            );

            // Trigger notifikasi ke instansi
            if ($instansi->user) {
                $this->kirimNotifikasiAman($instansi->user, new LaporanDiteruskanKeInstansi($penugasan), 'in_app', "Laporan baru #{$laporan->kode_pelacakan} telah diteruskan ke instansi Anda.");
            }

            // Trigger notifikasi ke pelapor
            if ($laporan->user) {
                $this->kirimNotifikasiAman($laporan->user, new LaporanStatusBerubah($laporan, 'diteruskan', "Laporan Anda telah diteruskan ke {$instansi->nama} untuk proses penanganan."), 'in_app', "Laporan #{$laporan->kode_pelacakan} diteruskan ke instansi mitra.");
            }

            return $penugasan;
        });
    }

    /**
     * 2. Instansi menerima penugasan laporan.
     * Status Penugasan: menunggu -> diterima
     * Status Laporan: diteruskan -> diterima_instansi
     */
    public function instansiTerima(PenugasanLaporan $penugasan, ?string $catatan = null): void
    {
        if ($penugasan->status !== 'menunggu') {
            throw new InvalidArgumentException("Penugasan berstatus '{$penugasan->status}' tidak dapat diterima.");
        }

        DB::transaction(function () use ($penugasan, $catatan) {
            $penugasan->update([
                'status'           => 'diterima',
                'diterima_at'      => now(),
                'catatan_instansi' => $catatan ?: $penugasan->catatan_instansi,
            ]);

            $laporan = $penugasan->laporan;
            $laporan->update([
                'status' => 'diterima_instansi',
            ]);

            LogAktivitas::catat(
                'penugasan_diterima',
                "Instansi {$penugasan->instansi->nama} menerima penugasan laporan #{$laporan->kode_pelacakan}",
                auth()->id()
            );

            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'diterima_instansi', "Laporan Anda telah diterima oleh pihak {$penugasan->instansi->nama} dan sedang dipersiapkan untuk penanganan."),
                    'in_app',
                    "Laporan #{$laporan->kode_pelacakan} telah diterima oleh pihak instansi."
                );
            }
        });
    }

    /**
     * 3. Instansi menolak penugasan laporan (misal: di luar wilayah cakupan).
     * Status Penugasan: menunggu -> ditolak
     * Status Laporan: diteruskan -> diverifikasi (kembali agar Admin bisa meneruskan ulang)
     */
    public function instansiTolak(PenugasanLaporan $penugasan, string $alasanTolak): void
    {
        if ($penugasan->status !== 'menunggu') {
            throw new InvalidArgumentException("Penugasan berstatus '{$penugasan->status}' tidak dapat ditolak.");
        }

        $alasanBersih = trim($alasanTolak);
        if ($alasanBersih === '') {
            throw new InvalidArgumentException("Alasan penolakan wajib diisi.");
        }

        if (! $penugasan->bolehDitolak()) {
            throw new InvalidArgumentException('Laporan ini sudah ditolak 3 instansi berbeda, sehingga wajib ditangani oleh instansi Anda.');
        }

        DB::transaction(function () use ($penugasan, $alasanBersih) {
            $penugasan->update([
                'status'       => 'ditolak',
                'alasan_tolak' => $alasanBersih,
            ]);

            $laporan = $penugasan->laporan;
            // Alur Bisnis: kembali ke status "diverifikasi" agar Admin bisa meneruskan ulang
            $laporan->update([
                'status' => 'diverifikasi',
            ]);

            // Catat tanggapan riwayat
            $this->catatTanggapanAman(
                $laporan,
                $penugasan->diteruskanOleh,
                "Penugasan ditolak oleh {$penugasan->instansi->nama}. Alasan: {$alasanBersih}. Laporan dikembalikan ke antrean verifikasi Admin.",
                'diverifikasi'
            );

            LogAktivitas::catat(
                'penugasan_ditolak',
                "Instansi {$penugasan->instansi->nama} menolak penugasan #{$laporan->kode_pelacakan}. Alasan: {$alasanBersih}",
                auth()->id()
            );

            // Notifikasi ke admin penerus
            if ($penugasan->diteruskanOleh && class_exists(Notifikasi::class)) {
                try {
                    Notifikasi::create([
                        'user_id'     => $penugasan->diteruskanOleh->id,
                        'jenis'       => 'penugasan_ditolak',
                        'isi'         => "Instansi {$penugasan->instansi->nama} menolak penugasan laporan #{$laporan->kode_pelacakan}. Alasan: {$alasanBersih}",
                        'saluran'     => 'in_app',
                        'status_baca' => 'belum_dibaca',
                        'created_at'  => now(),
                    ]);
                } catch (\Throwable $e) {
                    // Abaikan jika tabel notifikasi custom tidak tersedia
                }
            }
        });
    }

    /**
     * 4. Instansi mulai aksi penanganan kasus.
     * Status Penugasan: diterima -> ditangani
     * Status Laporan: diterima_instansi -> ditangani
     */
    public function instansiMulaiMenangani(PenugasanLaporan $penugasan, ?string $catatan = null): void
    {
        if (!in_array($penugasan->status, ['diterima', 'ditangani'], true)) {
            throw new InvalidArgumentException("Penugasan berstatus '{$penugasan->status}' tidak dapat dialihkan ke penanganan.");
        }

        DB::transaction(function () use ($penugasan, $catatan) {
            $penugasan->update([
                'status'           => 'ditangani',
                'catatan_instansi' => $catatan ?: $penugasan->catatan_instansi,
            ]);

            $laporan = $penugasan->laporan;
            $laporan->update([
                'status' => 'ditangani',
            ]);

            LogAktivitas::catat(
                'laporan_ditangani',
                "Instansi {$penugasan->instansi->nama} memulai tindakan penanganan untuk laporan #{$laporan->kode_pelacakan}",
                auth()->id()
            );

            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'ditangani', "Instansi {$penugasan->instansi->nama} sedang melakukan tindakan penanganan dan pendampingan di lapangan."),
                    'in_app',
                    "Laporan #{$laporan->kode_pelacakan} sedang dalam penanganan aktif oleh instansi."
                );
            }
        });
    }

    /**
     * 5. Instansi menandai selesai penanganan dan mengajukan verifikasi ke Admin.
     * Syarat: Minimal harus ada 1 bukti penanganan yang diunggah.
     * Status Penugasan: ditangani/diterima -> menunggu_verifikasi
     * Status Laporan: ditangani -> menunggu_verifikasi
     */
    public function instansiTandaiSelesai(PenugasanLaporan $penugasan, ?string $catatan = null): void
    {
        if (!in_array($penugasan->status, ['diterima', 'ditangani'], true)) {
            throw new InvalidArgumentException("Penugasan tidak dalam status penanganan yang sah untuk ditandai selesai.");
        }

        $jumlahBukti = $penugasan->buktiPenanganans()->count();
        if ($jumlahBukti === 0) {
            throw new InvalidArgumentException("Harap unggah minimal 1 foto/dokumen bukti penanganan sebelum menandai selesai.");
        }

        DB::transaction(function () use ($penugasan, $catatan) {
            $penugasan->update([
                'status'           => 'menunggu_verifikasi',
                'catatan_instansi' => $catatan ?: $penugasan->catatan_instansi,
            ]);

            $laporan = $penugasan->laporan;
            $laporan->update([
                'status' => 'menunggu_verifikasi',
            ]);

            LogAktivitas::catat(
                'tandai_selesai_diajukan',
                "Instansi {$penugasan->instansi->nama} menandai penanganan selesai untuk laporan #{$laporan->kode_pelacakan} dan menunggu verifikasi Admin",
                auth()->id()
            );

            // Notifikasi ke seluruh Admin
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $this->kirimNotifikasiAman(
                    $admin,
                    new BuktiMenungguVerifikasi($penugasan),
                    'in_app',
                    "Instansi {$penugasan->instansi->nama} mengajukan verifikasi selesai untuk laporan #{$laporan->kode_pelacakan}."
                );
            }

            // Notifikasi ke pengguna bahwa laporan masuk tahap verifikasi penutupan
            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'menunggu_verifikasi', "Penanganan oleh instansi telah selesai dilakukan dan berkas bukti sedang diverifikasi oleh Administrator."),
                    'in_app',
                    "Penanganan laporan #{$laporan->kode_pelacakan} telah selesai dan sedang diverifikasi Admin."
                );
            }
        });
    }

    /**
     * 6. Admin memeriksa bukti dan MENYETUJUI.
     * Status Bukti: disetujui
     * Status Penugasan: selesai
     * Status Laporan: selesai (otomatis tampil selesai di dashboard Pengguna dan Admin)
     */
    public function adminSetujuiBukti(PenugasanLaporan $penugasan, User $admin, ?string $catatan = null): void
    {
        if ($penugasan->status !== 'menunggu_verifikasi') {
            throw new InvalidArgumentException("Penugasan tidak berstatus 'menunggu_verifikasi'.");
        }

        DB::transaction(function () use ($penugasan, $admin, $catatan) {
            // Update seluruh bukti pada penugasan ini
            $penugasan->buktiPenanganans()->where('status_verifikasi', 'menunggu')->update([
                'status_verifikasi' => 'disetujui',
                'diverifikasi_oleh' => $admin->id,
                'catatan_admin'     => $catatan,
                'updated_at'        => now(),
            ]);

            $penugasan->update([
                'status'     => 'selesai',
                'selesai_at' => now(),
            ]);

            $laporan = $penugasan->laporan;
            $laporan->update([
                'status'         => 'selesai',
                'ditangani_oleh' => $admin->admin?->id ?? $laporan->ditangani_oleh,
            ]);

            TanggapanLaporan::create([
                'laporan_id'              => $laporan->id,
                'admin_id'                => $admin->admin?->id ?? 1,
                'isi_tanggapan'           => "Bukti penanganan oleh instansi {$penugasan->instansi->nama} telah diperiksa dan disetujui oleh Admin. Kasus resmi dinyatakan selesai tuntas." . ($catatan ? " Catatan: {$catatan}" : ''),
                'status_laporan_saat_itu' => 'selesai',
                'created_at'              => now(),
            ]);

            LogAktivitas::catat(
                'bukti_disetujui',
                "Admin {$admin->nama} menyetujui bukti penanganan laporan #{$laporan->kode_pelacakan}. Status selesai tuntas.",
                $admin->id
            );

            // Notifikasi ke instansi
            if ($penugasan->instansi?->user) {
                $this->kirimNotifikasiAman(
                    $penugasan->instansi->user,
                    new BuktiDisetujui($penugasan, $catatan),
                    'in_app',
                    "Bukti penanganan laporan #{$laporan->kode_pelacakan} telah disetujui Admin. Laporan selesai."
                );
            }

            // Notifikasi ke pelapor
            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'selesai', "Laporan Anda telah selesai ditangani secara tuntas dan berkas penanganan telah disetujui oleh Administrator. Terima kasih atas kepercayaan Anda pada Ruang Puan."),
                    'in_app',
                    "Laporan #{$laporan->kode_pelacakan} telah selesai ditangani secara tuntas."
                );
            }
        });
    }

    /**
     * 7. Admin memeriksa bukti dan MENOLAK.
     * Status Bukti: ditolak
     * Status Penugasan: ditangani (kembali ke sedang ditangani dengan catatan Admin)
     * Status Laporan: ditangani
     */
    public function adminTolakBukti(PenugasanLaporan $penugasan, User $admin, string $catatan): void
    {
        if ($penugasan->status !== 'menunggu_verifikasi') {
            throw new InvalidArgumentException("Penugasan tidak berstatus 'menunggu_verifikasi'.");
        }

        $catatanBersih = trim($catatan);
        if ($catatanBersih === '') {
            throw new InvalidArgumentException("Catatan penolakan bukti wajib diisi oleh Admin.");
        }

        DB::transaction(function () use ($penugasan, $admin, $catatanBersih) {
            $penugasan->buktiPenanganans()->where('status_verifikasi', 'menunggu')->update([
                'status_verifikasi' => 'ditolak',
                'diverifikasi_oleh' => $admin->id,
                'catatan_admin'     => $catatanBersih,
                'updated_at'        => now(),
            ]);

            // Alur Bisnis: jika ditolak, kembali ke "Sedang ditangani" dengan catatan Admin
            $penugasan->update([
                'status' => 'ditangani',
            ]);

            $laporan = $penugasan->laporan;
            $laporan->update([
                'status' => 'ditangani',
            ]);

            TanggapanLaporan::create([
                'laporan_id'              => $laporan->id,
                'admin_id'                => $admin->admin?->id ?? 1,
                'isi_tanggapan'           => "Verifikasi bukti penanganan ditolak oleh Admin. Catatan: {$catatanBersih}. Laporan dikembalikan ke status sedang ditangani oleh instansi.",
                'status_laporan_saat_itu' => 'ditangani',
                'created_at'              => now(),
            ]);

            LogAktivitas::catat(
                'bukti_ditolak',
                "Admin {$admin->nama} menolak bukti penanganan laporan #{$laporan->kode_pelacakan}. Catatan: {$catatanBersih}",
                $admin->id
            );

            // Notifikasi ke instansi
            if ($penugasan->instansi?->user) {
                $this->kirimNotifikasiAman(
                    $penugasan->instansi->user,
                    new BuktiDitolak($penugasan, $catatanBersih),
                    'in_app',
                    "Bukti penanganan laporan #{$laporan->kode_pelacakan} memerlukan revisi dari Admin: {$catatanBersih}"
                );
            }

            // Notifikasi ke pelapor
            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'ditangani', "Proses penanganan laporan oleh pihak instansi masih berlanjut untuk penyempurnaan tindakan."),
                    'in_app',
                    "Penanganan laporan #{$laporan->kode_pelacakan} masih berlangsung."
                );
            }
        });
    }

    /**
     * 8. Admin memverifikasi laporan di tahap awal (dari 'diterima' -> 'diverifikasi').
     */
    public function adminVerifikasiAwal(Laporan $laporan, User $admin, ?string $catatan = null): void
    {
        if ($laporan->status !== 'diterima') {
            throw new InvalidArgumentException("Hanya laporan berstatus 'diterima' yang dapat diverifikasi.");
        }

        DB::transaction(function () use ($laporan, $admin, $catatan) {
            $laporan->update([
                'status'         => 'diverifikasi',
                'ditangani_oleh' => $admin->admin?->id ?? $laporan->ditangani_oleh,
            ]);

            if ($catatan) {
                TanggapanLaporan::create([
                    'laporan_id'              => $laporan->id,
                    'admin_id'                => $admin->admin?->id ?? 1,
                    'isi_tanggapan'           => $catatan,
                    'status_laporan_saat_itu' => 'diverifikasi',
                    'created_at'              => now(),
                ]);
            }

            LogAktivitas::catat(
                'laporan_diverifikasi',
                "Laporan #{$laporan->kode_pelacakan} diverifikasi oleh Admin",
                $admin->id
            );

            if ($laporan->user) {
                $this->kirimNotifikasiAman(
                    $laporan->user,
                    new LaporanStatusBerubah($laporan, 'diverifikasi', "Laporan Anda telah diverifikasi oleh tim Admin dan sedang dipersiapkan untuk diteruskan ke instansi rujukan terkait."),
                    'in_app',
                    "Laporan #{$laporan->kode_pelacakan} telah diverifikasi."
                );
            }
        });
    }

    /**
     * Catat tanggapan timeline laporan dengan memastikan admin_id merujuk ke tabel admins.
     */
    private function catatTanggapanAman(Laporan $laporan, ?User $adminUser, string $isiTanggapan, string $statusSaatItu): void
    {
        $adminId = $adminUser?->admin?->id
            ?? $laporan->ditangani_oleh
            ?? \App\Models\Admin::query()->value('id');

        if (! $adminId) {
            return;
        }

        TanggapanLaporan::create([
            'laporan_id'              => $laporan->id,
            'admin_id'                => $adminId,
            'isi_tanggapan'           => $isiTanggapan,
            'status_laporan_saat_itu' => $statusSaatItu,
            'created_at'              => now(),
        ]);
    }

    /**
     * Helper pengiriman notifikasi yang aman (tidak menggagalkan transaksi jika mail service bermasalah).
     */
    private function kirimNotifikasiAman(User $user, $notification, string $saluran = 'in_app', ?string $isiTeks = null): void
    {
        // 1. Simpan ke model Notifikasi internal aplikasi jika ada
        if ($isiTeks && class_exists(\App\Models\Notifikasi::class)) {
            try {
                \App\Models\Notifikasi::create([
                    'user_id'     => $user->id,
                    'jenis'       => class_basename($notification),
                    'isi'         => $isiTeks,
                    'saluran'     => $saluran,
                    'status_baca' => 'belum_dibaca',
                    'created_at'  => now(),
                ]);
            } catch (\Throwable $e) {
                // Abaikan jika tabel notifikasi custom belum dimigrasikan
            }
        }

        // 2. Kirim via Laravel Notification subsystem
        try {
            $user->notify($notification);
        } catch (\Throwable $e) {
            // Lanjutkan jika mail server lokal belum disetup
        }
    }
}

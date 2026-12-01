<?php

namespace App\Console\Commands;

use App\Models\LogAktivitas;
use App\Models\PenugasanLaporan;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CekPenugasanTerlambat extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'penugasan:cek-terlambat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memeriksa dan menandai penugasan instansi yang melewati batas waktu respons (SLA) serta memberi notifikasi ke Admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        $penugasanTerlambat = PenugasanLaporan::with(['instansi', 'laporan'])
            ->where('status', 'menunggu')
            ->where('batas_respons_at', '<', $now)
            ->get();

        $count = $penugasanTerlambat->count();

        if ($count === 0) {
            $this->info('Tidak ada penugasan instansi yang melewati batas waktu respons.');
            return 0;
        }

        $this->warn("Ditemukan {$count} penugasan yang melewati batas waktu respons:");

        $admins = User::where('role', 'admin')->get();

        foreach ($penugasanTerlambat as $penugasan) {
            $instansiNama = $penugasan->instansi->nama ?? 'Instansi #' . $penugasan->instansi_id;
            $kodeLaporan = $penugasan->laporan->kode_laporan ?? 'Laporan #' . $penugasan->laporan_id;

            $this->line("- Kasus {$kodeLaporan} pada {$instansiNama} (Batas: {$penugasan->batas_respons_at})");

            // Catat ke LogAktivitas jika tabel tersedia
            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id' => $penugasan->diteruskan_oleh ?? ($admins->first()?->id ?? 1),
                    'laporan_id' => $penugasan->laporan_id,
                    'status_sebelum' => 'menunggu',
                    'status_sesudah' => 'menunggu (terlambat)',
                    'catatan' => "Peringatan SLA: Instansi {$instansiNama} belum merespons penugasan kasus {$kodeLaporan} melampaui batas waktu ({$penugasan->batas_respons_at}).",
                ]);
            }

            Log::warning("SLA Terlewat: Penugasan #{$penugasan->id} ({$kodeLaporan}) pada instansi {$instansiNama} melewati batas respons {$penugasan->batas_respons_at}");
        }

        $this->info("Pemeriksaan selesai. {$count} penugasan telah dicatat dan dilaporkan.");
        return 0;
    }
}

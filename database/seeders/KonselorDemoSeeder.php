<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\JadwalKonsultasi;
use App\Models\Konselor;
use App\Models\Konsultasi;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pesan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data demo konselor lengkap + sesi konsultasi untuk mencoba fitur chat.
 *
 * Jalankan:
 *   php artisan db:seed --class=KonselorDemoSeeder
 *
 * Opsional, pilih akun pengguna yang dipakai untuk sesi chat:
 *   DEMO_PENGGUNA_EMAIL=emailkamu@gmail.com php artisan db:seed --class=KonselorDemoSeeder
 *
 * Semua nama, nomor STR/SIPP, dan rekening di bawah ini fiktif, khusus untuk demo.
 */
class KonselorDemoSeeder extends Seeder
{
    private const PASSWORD = 'password123';

    private const PENGGUNA_DEMO = 'demo.pengguna@ruangpuan.test';

    /** Jam mulai slot jadwal yang dibuat untuk 7 hari ke depan. */
    private const JAM_SLOT = ['09:00', '11:00', '14:00', '16:00', '19:30'];

    public function run(): void
    {
        $adminId = Admin::query()->value('id');

        $konselors = $this->buatKonselor($adminId);
        $this->buatJadwal($konselors);

        $pengguna = $this->tentukanPengguna();
        $this->buatSesiDemo($pengguna, $konselors);

        $this->ringkasan($pengguna, $konselors);
    }

    // ------------------------------------------------------------------
    // 1. Konselor
    // ------------------------------------------------------------------

    private function dataKonselor(): array
    {
        return [
            [
                'email' => 'dewi.lestari@ruangpuan.test',
                'nama' => 'Dewi Lestari, M.Psi.',
                'alias' => 'Dewi',
                'kota' => 'Jakarta Selatan', 'provinsi' => 'DKI Jakarta', 'no_hp' => '081200000101',
                'gelar' => 'Psikolog Klinis',
                'spesialisasi' => ['Trauma dan kekerasan', 'Kecemasan', 'Konseling individu'],
                'pengalaman_tahun' => 9, 'tarif' => 150000, 'durasi_sesi' => 60,
                'pendidikan' => "S1 Psikologi\nS2 Profesi Psikologi Klinis Dewasa",
                'bahasa' => 'Indonesia, Inggris',
                'bio' => 'Mendampingi perempuan dewasa yang sedang pulih dari pengalaman kekerasan, kecemasan, dan tekanan hidup. Pendekatan saya tenang dan tidak menghakimi: kamu yang menentukan seberapa banyak yang ingin diceritakan.',
                'no_str' => 'DEMO-STR-0001', 'no_sipp' => 'DEMO-SIPP-0001',
                'bank' => 'BCA',
            ],
            [
                'email' => 'rina.kartika@ruangpuan.test',
                'nama' => 'Rina Kartika, M.Psi.',
                'alias' => 'Rina',
                'kota' => 'Bandung', 'provinsi' => 'Jawa Barat', 'no_hp' => '081200000102',
                'gelar' => 'Psikolog',
                'spesialisasi' => ['Relasi dan keluarga', 'Kesehatan mental remaja', 'Konseling pasangan'],
                'pengalaman_tahun' => 7, 'tarif' => 125000, 'durasi_sesi' => 60,
                'pendidikan' => "S1 Psikologi\nS2 Psikologi Profesi",
                'bahasa' => 'Indonesia, Sunda',
                'bio' => 'Fokus pada dinamika relasi, konflik keluarga, dan pendampingan remaja putri. Sesi saya berjalan santai, dengan langkah kecil yang bisa langsung dicoba dalam keseharian.',
                'no_str' => 'DEMO-STR-0002', 'no_sipp' => 'DEMO-SIPP-0002',
                'bank' => 'Mandiri',
            ],
            [
                'email' => 'sinta.maharani@ruangpuan.test',
                'nama' => 'Sinta Maharani, S.Psi.',
                'alias' => 'Sinta',
                'kota' => 'Surabaya', 'provinsi' => 'Jawa Timur', 'no_hp' => '081200000103',
                'gelar' => 'Konselor Pendamping',
                'spesialisasi' => ['Konseling krisis', 'Pendampingan penyintas KDRT'],
                'pengalaman_tahun' => 5, 'tarif' => 100000, 'durasi_sesi' => 45,
                'pendidikan' => "S1 Psikologi\nPelatihan Konseling Krisis dan Pendampingan Korban",
                'bahasa' => 'Indonesia, Jawa',
                'bio' => 'Pendamping di lembaga layanan perempuan dengan pengalaman menemani penyintas pada tahap awal: menenangkan diri, menyusun langkah aman, dan mengenali pilihan yang tersedia.',
                'no_str' => 'DEMO-STR-0003', 'no_sipp' => 'DEMO-SIPP-0003',
                'bank' => 'BNI',
            ],
            [
                'email' => 'anindya.putri@ruangpuan.test',
                'nama' => 'Anindya Putri, M.Psi.',
                'alias' => 'Anindya',
                'kota' => 'Yogyakarta', 'provinsi' => 'DI Yogyakarta', 'no_hp' => '081200000104',
                'gelar' => 'Psikolog Klinis',
                'spesialisasi' => ['Pemulihan trauma', 'Kecemasan dan depresi', 'Gangguan tidur'],
                'pengalaman_tahun' => 11, 'tarif' => 200000, 'durasi_sesi' => 60,
                'pendidikan' => "S1 Psikologi\nS2 Profesi Psikologi Klinis",
                'bahasa' => 'Indonesia, Inggris',
                'bio' => 'Berpengalaman mendampingi pemulihan trauma jangka panjang, kecemasan, dan depresi. Saya percaya pemulihan tidak harus cepat; yang penting terasa aman di setiap langkah.',
                'no_str' => 'DEMO-STR-0004', 'no_sipp' => 'DEMO-SIPP-0004',
                'bank' => 'BRI',
            ],
            [
                'email' => 'maya.wulandari@ruangpuan.test',
                'nama' => 'Maya Wulandari, M.Psi.',
                'alias' => 'Maya',
                'kota' => 'Medan', 'provinsi' => 'Sumatera Utara', 'no_hp' => '081200000105',
                'gelar' => 'Psikolog',
                'spesialisasi' => ['Stres dan kelelahan kerja', 'Pengembangan diri', 'Pengasuhan'],
                'pengalaman_tahun' => 6, 'tarif' => 125000, 'durasi_sesi' => 60,
                'pendidikan' => "S1 Psikologi\nS2 Psikologi Profesi",
                'bahasa' => 'Indonesia, Inggris',
                'bio' => 'Mendampingi perempuan bekerja dan ibu muda yang kewalahan membagi peran. Sesi kita fokus pada batasan yang sehat, istirahat yang cukup, dan kembali percaya pada diri sendiri.',
                'no_str' => 'DEMO-STR-0005', 'no_sipp' => 'DEMO-SIPP-0005',
                'bank' => 'BCA',
            ],
        ];
    }

    /** @return array<int, Konselor> */
    private function buatKonselor(?int $adminId): array
    {
        $hasil = [];

        foreach ($this->dataKonselor() as $d) {
            $user = User::where('email', $d['email'])->first() ?? new User();
            $user->forceFill([
                'nama' => $d['nama'],
                'email' => $d['email'],
                'alias' => $d['alias'],
                'password' => Hash::make(self::PASSWORD),
                'role' => 'konselor',
                'status' => 'aktif',
                'email_verified_at' => now(),
                'no_hp' => $d['no_hp'],
                'kota' => $d['kota'],
                'provinsi' => $d['provinsi'],
            ])->save();

            $konselor = Konselor::where('user_id', $user->id)->first() ?? new Konselor();
            $konselor->forceFill([
                'user_id' => $user->id,
                'no_str' => $d['no_str'],
                'no_sipp' => $d['no_sipp'],
                'bidang_keahlian' => implode(', ', $d['spesialisasi']),
                'spesialisasi' => $d['spesialisasi'],
                'tarif' => $d['tarif'],
                'durasi_sesi' => $d['durasi_sesi'],
                'dokumen_verifikasi' => 'dokumen-demo/str-sipp-demo.pdf',
                'dokumen_ijazah' => 'dokumen-demo/ijazah-demo.pdf',
                'status_verifikasi' => 'disetujui',
                'diverifikasi_oleh' => $adminId,
                'diverifikasi_at' => now(),
                'alasan_penolakan' => null,
                'gelar' => $d['gelar'],
                'bio' => $d['bio'],
                'pendidikan' => $d['pendidikan'],
                'pengalaman_tahun' => $d['pengalaman_tahun'],
                'bahasa' => $d['bahasa'],
                'masa_berlaku_str' => now()->addYears(3)->toDateString(),
                'masa_berlaku_sipp' => now()->addYears(3)->toDateString(),
                'kebijakan_pembatalan' => 'Jadwal dapat diubah paling lambat 24 jam sebelum sesi dimulai.',
                'rekening_bank' => $d['bank'],
                'rekening_nomor' => '0000' . str_pad((string) $user->id, 6, '0', STR_PAD_LEFT),
                'rekening_atas_nama' => $d['nama'],
                'kode_etik_disetujui_at' => now(),
            ])->save();

            $hasil[$d['email']] = $konselor;
        }

        return $hasil;
    }

    // ------------------------------------------------------------------
    // 2. Jadwal 7 hari ke depan
    // ------------------------------------------------------------------

    /** @param array<string, Konselor> $konselors */
    private function buatJadwal(array $konselors): void
    {
        foreach ($konselors as $konselor) {
            for ($hari = 1; $hari <= 7; $hari++) {
                $tanggal = now()->addDays($hari)->toDateString();

                foreach (self::JAM_SLOT as $jam) {
                    $this->ambilJadwal($konselor, $tanggal, $jam);
                }
            }
        }
    }

    /** Ambil slot jadwal yang sudah ada, atau buat baru dengan status tersedia. */
    private function ambilJadwal(Konselor $konselor, string $tanggal, string $jam): JadwalKonsultasi
    {
        $mulai = $jam . ':00';

        $jadwal = JadwalKonsultasi::where('konselor_id', $konselor->id)
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', $mulai)
            ->first();

        if (!$jadwal) {
            $selesai = Carbon::createFromFormat('H:i', $jam)
                ->addMinutes((int) ($konselor->durasi_sesi ?: 60))
                ->format('H:i:s');

            $jadwal = new JadwalKonsultasi();
            $jadwal->forceFill([
                'konselor_id' => $konselor->id,
                'tanggal' => $tanggal,
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'status' => 'tersedia',
            ])->save();
        }

        return $jadwal;
    }

    // ------------------------------------------------------------------
    // 3. Pengguna untuk uji chat
    // ------------------------------------------------------------------

    private function tentukanPengguna(): User
    {
        $email = env('DEMO_PENGGUNA_EMAIL');
        $pengguna = null;

        if ($email) {
            $pengguna = User::where('email', $email)->first();
            if (!$pengguna) {
                $this->command?->warn("Akun {$email} tidak ditemukan, memakai akun pengguna lain.");
            }
        }

        $pengguna ??= User::where('role', 'pengguna')
            ->where('email', '!=', self::PENGGUNA_DEMO)
            ->latest('id')
            ->first();

        if (!$pengguna) {
            $pengguna = User::where('email', self::PENGGUNA_DEMO)->first() ?? new User();
            $pengguna->forceFill([
                'nama' => 'Pengguna Demo',
                'email' => self::PENGGUNA_DEMO,
                'alias' => 'Demo',
                'password' => Hash::make(self::PASSWORD),
                'role' => 'pengguna',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ])->save();
        }

        return $pengguna;
    }

    // ------------------------------------------------------------------
    // 4. Sesi konsultasi: berlangsung, selesai, terjadwal, menunggu bayar
    // ------------------------------------------------------------------

    /** @param array<string, Konselor> $konselors */
    private function buatSesiDemo(User $pengguna, array $konselors): void
    {
        $dewi = $konselors['dewi.lestari@ruangpuan.test'];
        $rina = $konselors['rina.kartika@ruangpuan.test'];
        $anindya = $konselors['anindya.putri@ruangpuan.test'];
        $sinta = $konselors['sinta.maharani@ruangpuan.test'];

        // A. Sesi yang sedang berlangsung dengan Dewi: chat langsung bisa dicoba.
        if (!$this->sudahAda($pengguna, $dewi, 'berlangsung', now()->toDateString())) {
            $mulai = now()->subMinutes(10);
            if (!$mulai->isSameDay(now())) {
                $mulai = now()->startOfDay();
            }
            $selesai = now()->addHours(3);
            if (!$selesai->isSameDay($mulai)) {
                $selesai = $mulai->copy()->setTime(23, 59, 0);
            }

            $konsultasi = $this->buatSesi($pengguna, $dewi, $mulai, $selesai, 'berlangsung', true);

            $this->kirimPesan($konsultasi, $dewi->user_id, 'Halo, terima kasih sudah menghubungi Ruang Puan. Saya Dewi.', $mulai->copy()->addMinutes(1));
            $this->kirimPesan($konsultasi, $dewi->user_id, 'Di sini kamu boleh bercerita dengan caramu sendiri, tanpa harus berurutan. Kita mulai dari bagian yang paling ingin kamu sampaikan hari ini.', $mulai->copy()->addMinutes(2));
        }

        // B. Sesi yang sudah selesai kemarin dengan Sinta, lengkap dengan riwayat chat.
        $kemarin = now()->subDay();
        if (!$this->sudahAda($pengguna, $sinta, 'selesai', $kemarin->toDateString())) {
            $mulai = $kemarin->copy()->setTime(14, 0, 0);
            $selesai = $kemarin->copy()->setTime(14, 45, 0);
            $konsultasi = $this->buatSesi($pengguna, $sinta, $mulai, $selesai, 'selesai', true);

            $percakapan = [
                [false, 'Halo, selamat siang. Saya Sinta. Bagaimana kabarmu hari ini?', 1],
                [true, 'Siang, Kak. Lumayan, tapi akhir-akhir ini saya susah tidur.', 3],
                [false, 'Terima kasih sudah mau cerita. Sudah berapa lama susah tidurnya?', 4],
                [true, 'Sekitar dua minggu. Kepala rasanya penuh terus kalau malam.', 7],
                [false, 'Wajar kalau pikiran terasa ramai saat tubuh sedang lelah dan tertekan. Kamu tidak sedang berlebihan.', 8],
                [false, 'Coba satu hal kecil malam ini: tulis semua yang berputar di kepala di kertas, lalu tutup bukunya. Setelah itu tarik napas empat hitungan, hembuskan enam hitungan, ulangi lima kali.', 10],
                [true, 'Oke, Kak, saya coba. Boleh saya kabari lagi besok?', 13],
                [false, 'Boleh sekali. Kalau malam ini terasa berat, kamu tidak sendirian. Hubungi orang yang kamu percaya, atau layanan bantuan di Direktori Ruang Puan.', 15],
                [true, 'Terima kasih, Kak. Saya merasa lebih tenang sekarang.', 17],
                [false, 'Sama-sama. Sampai jumpa di sesi berikutnya, ya. Jaga dirimu.', 18],
            ];
            foreach ($percakapan as [$dariPengguna, $isi, $menit]) {
                $this->kirimPesan($konsultasi, $dariPengguna ? $pengguna->id : $sinta->user_id, $isi, $mulai->copy()->addMinutes($menit));
            }
        }

        // C. Sesi terjadwal besok dengan Rina (chat belum aktif).
        $besok = now()->addDay()->toDateString();
        if (!$this->sudahAda($pengguna, $rina, 'terjadwal', $besok)) {
            $jadwal = $this->ambilJadwal($rina, $besok, '11:00');
            if ($jadwal->status === 'tersedia') {
                $this->buatSesi($pengguna, $rina, null, null, 'terjadwal', true, $jadwal);
            }
        }

        // D. Pemesanan yang masih menunggu pembayaran dengan Anindya.
        $lusa = now()->addDays(2)->toDateString();
        $sudahMenunggu = Pemesanan::where('user_id', $pengguna->id)
            ->where('status', 'menunggu_pembayaran')
            ->whereHas('jadwal', fn ($q) => $q->where('konselor_id', $anindya->id))
            ->exists();
        if (!$sudahMenunggu) {
            $jadwal = $this->ambilJadwal($anindya, $lusa, '16:00');
            if ($jadwal->status === 'tersedia') {
                $jadwal->forceFill(['status' => 'terpesan'])->save();

                $pemesanan = new Pemesanan();
                $pemesanan->forceFill([
                    'user_id' => $pengguna->id,
                    'jadwal_id' => $jadwal->id,
                    'status' => 'menunggu_pembayaran',
                    'total_biaya' => $anindya->tarif,
                    'status_pembayaran' => 'pending',
                ])->save();

                $pembayaran = new Pembayaran();
                $pembayaran->forceFill([
                    'pemesanan_id' => $pemesanan->id,
                    'no_invoice' => 'INV-DEMO-' . strtoupper(Str::random(8)),
                    'jumlah' => $anindya->tarif,
                    'metode' => null,
                    'status' => 'menunggu',
                ])->save();
            }
        }
    }

    /** Apakah pengguna sudah punya sesi dengan status & tanggal ini bersama konselor tersebut. */
    private function sudahAda(User $pengguna, Konselor $konselor, string $status, string $tanggal): bool
    {
        return DB::table('konsultasis')
            ->join('pemesanans', 'pemesanans.id', '=', 'konsultasis.pemesanan_id')
            ->join('jadwal_konsultasis', 'jadwal_konsultasis.id', '=', 'pemesanans.jadwal_id')
            ->where('pemesanans.user_id', $pengguna->id)
            ->where('jadwal_konsultasis.konselor_id', $konselor->id)
            ->where('konsultasis.status', $status)
            ->whereDate('konsultasis.tanggal_konsultasi', $tanggal)
            ->exists();
    }

    /**
     * Buat jadwal (bila belum ada), pemesanan lunas, pembayaran, dan konsultasi.
     */
    private function buatSesi(
        User $pengguna,
        Konselor $konselor,
        ?Carbon $mulai,
        ?Carbon $selesai,
        string $statusKonsultasi,
        bool $lunas,
        ?JadwalKonsultasi $jadwal = null
    ): Konsultasi {
        if (!$jadwal) {
            $jadwal = new JadwalKonsultasi();
            $jadwal->forceFill([
                'konselor_id' => $konselor->id,
                'tanggal' => $mulai->toDateString(),
                'jam_mulai' => $mulai->format('H:i:s'),
                'jam_selesai' => $selesai->format('H:i:s'),
                'status' => 'terpesan',
            ])->save();
        } else {
            $jadwal->forceFill(['status' => 'terpesan'])->save();
        }

        $pemesanan = new Pemesanan();
        $pemesanan->forceFill([
            'user_id' => $pengguna->id,
            'jadwal_id' => $jadwal->id,
            'status' => $lunas ? 'terkonfirmasi' : 'menunggu_pembayaran',
            'total_biaya' => $konselor->tarif,
            'status_pembayaran' => $lunas ? 'lunas' : 'pending',
            'metode_pembayaran' => $lunas ? 'Transfer Bank' : null,
        ])->save();

        $pembayaran = new Pembayaran();
        $pembayaran->forceFill([
            'pemesanan_id' => $pemesanan->id,
            'no_invoice' => 'INV-DEMO-' . strtoupper(Str::random(8)),
            'jumlah' => $konselor->tarif,
            'metode' => 'simulasi',
            'status' => $lunas ? 'berhasil' : 'menunggu',
            'waktu_bayar' => $lunas ? now() : null,
        ])->save();

        $konsultasi = new Konsultasi();
        $konsultasi->forceFill([
            'pemesanan_id' => $pemesanan->id,
            'tanggal_konsultasi' => Carbon::parse($jadwal->tanggal)->toDateString(),
            'jam_konsultasi' => $jadwal->jam_mulai,
            'status' => $statusKonsultasi,
        ])->save();

        return $konsultasi;
    }

    private function kirimPesan(Konsultasi $konsultasi, int $pengirimId, string $isi, Carbon $waktu): void
    {
        $pesan = new Pesan();
        $pesan->forceFill([
            'konsultasi_id' => $konsultasi->id,
            'pengirim_id' => $pengirimId,
            'isi_pesan' => $isi,
            'waktu_kirim' => $waktu,
        ])->save();
    }

    // ------------------------------------------------------------------
    // 5. Ringkasan di terminal
    // ------------------------------------------------------------------

    /** @param array<string, Konselor> $konselors */
    private function ringkasan(User $pengguna, array $konselors): void
    {
        if (!$this->command) {
            return;
        }

        $this->command->info('Data konselor demo siap.');
        $this->command->table(
            ['Konselor', 'Email', 'Password', 'Tarif', 'Sesi'],
            collect($konselors)->map(fn (Konselor $k) => [
                $k->user->nama,
                $k->user->email,
                self::PASSWORD,
                'Rp' . number_format((float) $k->tarif, 0, ',', '.'),
                ($k->durasi_sesi ?: 60) . ' menit',
            ])->values()->all()
        );
        $this->command->info("Sesi chat dibuat untuk pengguna: {$pengguna->email}");
        $this->command->line('Saat login sebagai konselor, pilih peran "Konselor" di formulir masuk.');
    }
}
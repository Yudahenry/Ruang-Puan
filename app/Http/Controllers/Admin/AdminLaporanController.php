<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuktiPenanganan;
use App\Models\Instansi;
use App\Models\Laporan;
use App\Models\PenugasanLaporan;
use App\Services\LaporanStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Laporan::with(['user', 'kota', 'kecamatan', 'penugasanAktif.instansi'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('kode_pelacakan', 'like', "%{$q}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$q}%")
                  ->orWhere('alamat_detail', 'like', "%{$q}%");
            });
        }

        $laporans = $query->paginate(15)->withQueryString();
        return view('admin.laporan.index', compact('laporans', 'status'));
    }

    public function show($id)
    {
        $laporan = Laporan::with([
            'user',
            'provinsi',
            'kota',
            'kecamatan',
            'buktiLaporans',
            'tanggapanLaporans.admin.user',
            'penugasans.instansi.user',
            'penugasans.buktiPenanganans',
        ])->findOrFail($id);

        // Rekomendasi Otomatis Instansi Terdekat Berdasarkan Wilayah Kejadian
        $semuaInstansiAktif = Instansi::with('wilayahs')
            ->where('status_verifikasi', 'aktif')
            ->get();

        $rekomendasiInstansis = collect();
        $instansiLainnya = collect();

        foreach ($semuaInstansiAktif as $instansi) {
            $cocokKecamatan = false;
            $cocokKota = false;

            if ($laporan->kecamatan_kode) {
                $cocokKecamatan = $instansi->wilayahs
                    ->where('level', 'kecamatan')
                    ->where('wilayah_kode', $laporan->kecamatan_kode)
                    ->isNotEmpty();
            }

            if ($laporan->kota_kode) {
                $cocokKota = $instansi->wilayahs
                    ->where('level', 'kota')
                    ->where('wilayah_kode', $laporan->kota_kode)
                    ->isNotEmpty();
            }

            if ($cocokKecamatan) {
                $instansi->tingkat_rekomendasi = 'Sangat Cocok (Cakupan Kecamatan)';
                $instansi->prioritas = 1;
                $rekomendasiInstansis->push($instansi);
            } elseif ($cocokKota) {
                $instansi->tingkat_rekomendasi = 'Cocok (Cakupan Kota/Kabupaten)';
                $instansi->prioritas = 2;
                $rekomendasiInstansis->push($instansi);
            } else {
                $instansiLainnya->push($instansi);
            }
        }

        $rekomendasiInstansis = $rekomendasiInstansis->sortBy('prioritas');

        $penugasanAktif = $laporan->penugasans->sortByDesc('id')->first();

        return view('admin.laporan.show', compact('laporan', 'rekomendasiInstansis', 'instansiLainnya', 'penugasanAktif'));
    }

    /**
     * Verifikasi Awal oleh Admin.
     */
    public function verifikasiAwal(Request $request, $id, LaporanStatusService $service)
    {
        $laporan = Laporan::findOrFail($id);
        $catatan = $request->input('catatan');

        $service->adminVerifikasiAwal($laporan, $this->adminUser(), $catatan);

        return redirect()->route('admin.laporan.show', $laporan->id)
                         ->with('success', 'Laporan berhasil diverifikasi.');
    }

    /**
     * Teruskan laporan ke instansi rujukan.
     */
    public function teruskanKeInstansi(Request $request, $id, LaporanStatusService $service)
    {
        $request->validate([
            'instansi_id'        => ['required', 'exists:instansis,id'],
            'batas_respons_jam'  => ['nullable', 'integer', 'min:1', 'max:168'],
            'catatan'            => ['nullable', 'string', 'max:1000'],
        ]);

        $laporan = Laporan::findOrFail($id);
        $instansi = Instansi::findOrFail($request->instansi_id);

        try {
            $service->teruskanKeInstansi(
            $laporan,
            $instansi,
            $this->adminUser(),
            $request->filled('batas_respons_jam') ? (int) $request->batas_respons_jam : null,
            $request->catatan
        );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['instansi_id' => $e->getMessage()]);
        }

        return redirect()->route('admin.laporan.show', $laporan->id)
                         ->with('success', "Laporan berhasil diteruskan ke {$instansi->nama}.");
    }

    /**
     * Setujui bukti penanganan dari instansi -> Laporan selesai.
     */
    public function setujuiBukti(Request $request, $penugasanId, LaporanStatusService $service)
    {
        $penugasan = PenugasanLaporan::with('laporan')->findOrFail($penugasanId);
        $catatan = $request->input('catatan') ?? $request->input('catatan_admin');

        $service->adminSetujuiBukti($penugasan, $this->adminUser(), $catatan);

        return redirect()->route('admin.laporan.show', $penugasan->laporan_id)
                         ->with('success', 'Bukti penanganan disetujui. Laporan resmi dinyatakan selesai.');
    }

    /**
     * Tolak bukti penanganan dari instansi -> kembali ke ditangani dengan catatan.
     */
    public function tolakBukti(Request $request, $penugasanId, LaporanStatusService $service)
    {
        $catatan = $request->input('catatan') ?? $request->input('catatan_admin');

        if (empty($catatan) || mb_strlen(trim($catatan)) < 5) {
            return back()->withErrors(['catatan' => 'Catatan alasan penolakan bukti wajib diisi minimal 5 karakter.']);
        }

        $penugasan = PenugasanLaporan::with('laporan')->findOrFail($penugasanId);

        $service->adminTolakBukti($penugasan, $this->adminUser(), $catatan);

        return redirect()->route('admin.laporan.show', $penugasan->laporan_id)
                         ->with('success', 'Bukti penanganan ditolak. Penugasan dikembalikan ke status sedang ditangani.');
    }

    /**
     * Unduh/Lihat file bukti penanganan privat untuk admin.
     */
    public function unduhBuktiPenanganan($buktiId)
    {
        $bukti = BuktiPenanganan::findOrFail($buktiId);

        abort_unless(Storage::disk('local')->exists($bukti->file_path), 404, 'File bukti tidak ditemukan di penyimpanan server.');

        return Storage::disk('local')->response($bukti->file_path, $bukti->nama_asli);
    }

    /**
     * Admin yang login lewat guard 'admin' bertipe Admin, sedangkan service butuh User.
     */
    private function adminUser(): \App\Models\User
    {
        $akun = auth()->user();

        if ($akun instanceof \App\Models\Admin) {
            $akun = $akun->user
                ?? \App\Models\User::where('role', 'admin')->where('email', $akun->email)->first();
        }

        abort_unless($akun instanceof \App\Models\User, 403, 'Akun admin tidak terhubung ke data pengguna.');

        return $akun;
    }
}

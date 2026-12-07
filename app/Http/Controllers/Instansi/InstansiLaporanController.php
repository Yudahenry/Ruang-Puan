<?php

namespace App\Http\Controllers\Instansi;

use App\Http\Controllers\Controller;
use App\Models\BuktiPenanganan;
use App\Models\KategoriKekerasan;
use App\Models\PenugasanLaporan;
use App\Services\ImageExifSanitizer;
use App\Services\LaporanStatusService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstansiLaporanController extends Controller
{
    use AuthorizesRequests;

    protected LaporanStatusService $statusService;

    public function __construct(LaporanStatusService $statusService)
    {
        $this->statusService = $statusService;
    }

    /**
     * Helper untuk mengambil penugasan milik instansi yang sedang login.
     */
    protected function getPenugasanOrFail($id): PenugasanLaporan
    {
        $instansi = Auth::user()->instansi;
        if (!$instansi) {
            abort(403, 'Profil instansi tidak ditemukan.');
        }

        $penugasan = PenugasanLaporan::where('instansi_id', $instansi->id)
            ->where('id', $id)
            ->with(['laporan.provinsi', 'laporan.kota', 'laporan.kecamatan', 'buktiPenanganans'])
            ->first();

        if (!$penugasan) {
            $penugasan = PenugasanLaporan::where('instansi_id', $instansi->id)
                ->where('laporan_id', $id)
                ->latest('id')
                ->with(['laporan.provinsi', 'laporan.kota', 'laporan.kecamatan', 'buktiPenanganans'])
                ->firstOrFail();
        }

        return $penugasan;
    }

    /**
     * Daftar Laporan / Penugasan Aktif.
     */
    public function index(Request $request)
    {
        $instansi = Auth::user()->instansi;
        if (!$instansi) {
            abort(403, 'Profil instansi tidak ditemukan.');
        }

        $query = PenugasanLaporan::where('instansi_id', $instansi->id)
            ->with(['laporan.kota', 'laporan.kecamatan']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: tampilkan penugasan yang aktif (menunggu, diterima, ditangani, menunggu_verifikasi)
            $query->whereIn('status', ['menunggu', 'diterima', 'ditangani', 'menunggu_verifikasi']);
        }

        // Filter Jenis Kasus
        if ($request->filled('jenis_kasus')) {
            $query->whereHas('laporan', function ($q) use ($request) {
                $q->where('jenis_kasus', $request->jenis_kasus);
            });
        }

        // Filter Tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        $penugasans = $query->latest()->paginate(10)->withQueryString();
        $kategoris = [
            'kekerasan_fisik'   => 'Kekerasan Fisik',
            'kekerasan_psikis'  => 'Kekerasan Psikis',
            'kekerasan_seksual' => 'Kekerasan Seksual',
            'kdrt'              => 'KDRT',
            'kekerasan_online'  => 'Kekerasan Berbasis Online',
            'lainnya'           => 'Lainnya',
        ];

        return view('instansi.laporan.index', compact('penugasans', 'kategoris', 'instansi'));
    }

    /**
     * Detail Laporan / Kasus.
     */
    public function show($id)
    {
        $penugasan = $this->getPenugasanOrFail($id);
        $this->authorize('view', $penugasan);

        $laporan = $penugasan->laporan;
        $buktiList = $penugasan->buktiPenanganans()->latest()->get();

        return view('instansi.laporan.show', compact('penugasan', 'laporan', 'buktiList'));
    }

    /**
     * Terima Penugasan Kasus.
     */
    public function terima($id)
    {
        $penugasan = $this->getPenugasanOrFail($id);
        $this->authorize('update', $penugasan);

        try {
            $this->statusService->instansiTerima($penugasan);
            return redirect()->route('instansi.laporan.show', $penugasan->id)
                ->with('success', 'Penugasan laporan berhasil diterima. Silakan lakukan koordinasi dan tindakan penanganan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Tolak Penugasan Kasus (Wajib alasan).
     */
    public function tolak(Request $request, $id)
    {
        $penugasan = $this->getPenugasanOrFail($id);
        $this->authorize('update', $penugasan);

        $request->validate([
            'alasan_tolak' => 'required|string|min:10|max:1000',
        ], [
            'alasan_tolak.required' => 'Alasan penolakan penugasan wajib diisi.',
            'alasan_tolak.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        try {
            $this->statusService->instansiTolak($penugasan, $request->input('alasan_tolak'), Auth::user());
            return redirect()->route('instansi.laporan.index')
                ->with('success', 'Penugasan laporan telah ditolak dan dikembalikan ke antrean verifikasi Admin.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update Penanganan: Catatan & Unggah Bukti Penanganan (Foto/Dokumen).
     */
    public function updatePenanganan(Request $request, $id)
    {
        $penugasan = $this->getPenugasanOrFail($id);
        $this->authorize('update', $penugasan);

        if ($penugasan->status === 'menunggu_verifikasi' || $penugasan->status === 'selesai' || $penugasan->status === 'ditolak') {
            return back()->with('error', 'Form penanganan sedang terkunci atau laporan sudah ditutup.');
        }

        $request->validate([
            'catatan' => 'nullable|string|max:3000',
            'bukti' => 'nullable|array|max:5',
            'bukti.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'keterangan_bukti' => 'nullable|string|max:500',
        ], [
            'bukti.max' => 'Maksimal 5 berkas bukti dapat diunggah sekaligus.',
            'bukti.*.mimes' => 'Format berkas bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.*.max' => 'Ukuran masing-masing berkas bukti tidak boleh lebih dari 5 MB.',
        ]);

        $catatan = $request->input('catatan');

        // Jika status masih 'diterima', transisikan ke 'ditangani'
        if ($penugasan->status === 'diterima') {
            $this->statusService->instansiMulaiMenangani($penugasan, $catatan, Auth::user());
        } elseif ($catatan) {
            $penugasan->update([
                'catatan_instansi' => $catatan,
            ]);
        }

        // Upload bukti jika ada
        if ($request->hasFile('bukti')) {
            $keterangan = $request->input('keterangan_bukti') ?: 'Bukti tindakan penanganan lapangan';
            foreach ($request->file('bukti') as $file) {
                $savedPath = ImageExifSanitizer::sanitizeAndStore($file, 'bukti_penanganan');
                BuktiPenanganan::create([
                    'penugasan_id' => $penugasan->id,
                    'file_path' => $savedPath,
                    'nama_asli' => $file->getClientOriginalName(),
                    'keterangan' => $keterangan,
                    'status_verifikasi' => 'menunggu',
                ]);
            }
        }

        return redirect()->route('instansi.laporan.show', $penugasan->id)
            ->with('success', 'Pembaruan tindakan penanganan dan berkas bukti berhasil disimpan.');
    }

    /**
     * Tandai Selesai: Membutuhkan minimal 1 bukti penanganan.
     */
    public function tandaiSelesai(Request $request, $id)
    {
        $penugasan = $this->getPenugasanOrFail($id);
        $this->authorize('update', $penugasan);

        $request->validate([
            'catatan_final' => 'nullable|string|max:2000',
        ]);

        // Cek minimal 1 bukti
        if ($penugasan->buktiPenanganans()->count() === 0) {
            return back()->with('error', 'Wajib mengunggah minimal satu bukti penanganan lapangan (foto/dokumen) sebelum menandai laporan selesai.');
        }

        try {
            $this->statusService->instansiTandaiSelesai($penugasan, $request->input('catatan_final'), Auth::user());
            return redirect()->route('instansi.laporan.show', $penugasan->id)
                ->with('success', 'Laporan berhasil ditandai selesai dan saat ini menunggu verifikasi akhir dari pihak Admin.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Riwayat Penugasan yang Selesai atau Ditolak.
     */
    public function riwayat(Request $request)
    {
        $instansi = Auth::user()->instansi;
        if (!$instansi) {
            abort(403, 'Profil instansi tidak ditemukan.');
        }

        $query = PenugasanLaporan::where('instansi_id', $instansi->id)
            ->whereIn('status', ['selesai', 'ditolak'])
            ->with(['laporan.kota', 'laporan.kecamatan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $riwayats = $query->latest('selesai_at')->paginate(15)->withQueryString();

        return view('instansi.riwayat', compact('riwayats', 'instansi'));
    }
}

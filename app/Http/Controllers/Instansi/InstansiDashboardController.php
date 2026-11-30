<?php

namespace App\Http\Controllers\Instansi;

use App\Http\Controllers\Controller;
use App\Models\PenugasanLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstansiDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $instansi = $user->instansi;

        if (!$instansi) {
            abort(403, 'Profil instansi Anda tidak ditemukan.');
        }

        // Statistik Penugasan untuk Instansi ini
        $baseQuery = PenugasanLaporan::where('instansi_id', $instansi->id);

        $laporanBaru = (clone $baseQuery)->where('status', 'menunggu')->count();
        $sedangDitangani = (clone $baseQuery)->whereIn('status', ['diterima', 'ditangani'])->count();
        $menungguVerifikasi = (clone $baseQuery)->where('status', 'menunggu_verifikasi')->count();
        $selesai = (clone $baseQuery)->where('status', 'selesai')->count();

        // Penugasan yang mendekati / lewat batas respons
        $penugasanMendesak = (clone $baseQuery)
            ->where('status', 'menunggu')
            ->where('batas_respons_at', '<=', now()->addHours(24))
            ->orderBy('batas_respons_at', 'asc')
            ->with(['laporan'])
            ->get();

        // Laporan masuk terbaru (5 terakhir yang menunggu atau baru diterima)
        $laporanTerbaru = (clone $baseQuery)
            ->with(['laporan.kota', 'laporan.kecamatan'])
            ->latest()
            ->take(6)
            ->get();

        return view('instansi.dashboard', compact(
            'instansi',
            'laporanBaru',
            'sedangDitangani',
            'menungguVerifikasi',
            'selesai',
            'penugasanMendesak',
            'laporanTerbaru'
        ));
    }
}

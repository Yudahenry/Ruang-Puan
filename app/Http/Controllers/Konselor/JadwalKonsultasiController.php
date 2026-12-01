<?php

namespace App\Http\Controllers\Konselor;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use Illuminate\Http\Request;

class JadwalKonsultasiController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->konselor) {
            abort(403, 'Akses ditolak. Anda belum terdaftar sebagai konselor.');
        }

        $konselor = $user->konselor;

        $kelengkapan = $konselor->kelengkapanProfil();
        $isProfilLengkap = $konselor->isProfilLengkap();

        $queryJadwal = JadwalKonsultasi::where('konselor_id', $konselor->id);

        if (method_exists(JadwalKonsultasi::class, 'pemesanans')) {
            $queryJadwal->with(['pemesanans' => function ($q) {
                $q->whereNotIn('status', ['batal', 'dibatalkan', 'ditolak', 'expired'])
                  ->with('user')
                  ->latest();
            }]);
        }

        $jadwals = $queryJadwal
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('konselor.jadwal', compact('konselor', 'jadwals', 'kelengkapan', 'isProfilLengkap'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->status === 'nonaktif') {
            return redirect()->back()->with('error', 'Akun Anda sedang dinonaktifkan oleh admin. Anda tidak dapat menambah jadwal.');
        }

        $konselor = $user->konselor;
        if (!$konselor || !$konselor->isProfilLengkap()) {
            return redirect()->route('konselor.profil.edit')
                ->with('error', 'Anda belum dapat menambahkan slot jadwal praktik karena profil dan kredensial belum lengkap. Silakan lengkapi seluruh profil terlebih dahulu.');
        }

        $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        // Cegah slot tumpang tindih pada tanggal yang sama untuk konselor ini
        $bentrok = JadwalKonsultasi::where('konselor_id', $konselor->id)
            ->whereDate('tanggal', $request->tanggal)
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Slot jadwal bertabrakan dengan jadwal praktik Anda yang sudah ada pada tanggal tersebut.');
        }

        JadwalKonsultasi::create([
            'konselor_id' => $konselor->id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'status' => 'tersedia',
        ]);

        return redirect()->route('konselor.jadwal')->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalKonsultasi::findOrFail($id);

        if ($jadwal->konselor_id === auth()->user()->konselor->id) {
            $jadwal->delete();
            return back()->with('success', 'Jadwal berhasil dihapus.');
        }

        abort(403);
    }
}
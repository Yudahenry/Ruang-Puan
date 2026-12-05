<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use App\Models\Konselor;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KonsultasiController extends Controller
{
    private const STATUS_PESANAN_AKTIF = [
        'pending',
        'menunggu_pembayaran',
        'menunggu_konfirmasi',
        'terkonfirmasi',
        'terjadwal',
        'berlangsung',
        'lunas',
        'selesai',
    ];

    /**
     * Menghitung waktu berakhir slot berdasarkan tanggal dan jam_selesai.
     */
    private function getWaktuBerakhirSlot(JadwalKonsultasi $jadwal): Carbon
    {
        $tanggalSaja = Carbon::parse($jadwal->tanggal)->format('Y-m-d');
        $jamSelesaiStr = $jadwal->jam_selesai ?: ($jadwal->jam_mulai ?: '23:59:59');

        if (strlen($jamSelesaiStr) === 5) {
            $jamSelesaiStr .= ':00';
        }

        return Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $tanggalSaja . ' ' . $jamSelesaiStr,
            config('app.timezone')
        );
    }

    /**
     * Mengambil daftar jadwal_id yang sedang memiliki pesanan aktif.
     */
    private function getJadwalTerpakaiIds()
    {
        return Pemesanan::whereIn('status', self::STATUS_PESANAN_AKTIF)
            ->pluck('jadwal_id')
            ->filter()
            ->unique()
            ->values();
    }

    /**
     * Mengembalikan koleksi jadwal yang jam sesinya masih berlaku dan belum dibooking user lain.
     */
    private function filterJadwalAktif($jadwals)
    {
        $sekarang = now();
        $jadwalTerpakaiIds = $this->getJadwalTerpakaiIds()->flip();

        return $jadwals->filter(function ($jadwal) use ($sekarang, $jadwalTerpakaiIds) {
            if ($sekarang->greaterThanOrEqualTo($this->getWaktuBerakhirSlot($jadwal))) {
                return false;
            }

            if (strtolower((string) ($jadwal->status ?? 'tersedia')) !== 'tersedia') {
                return false;
            }

            if ($jadwalTerpakaiIds->has($jadwal->id)) {
                return false;
            }

            return ! Pemesanan::where('jadwal_id', $jadwal->id)
                ->whereIn('status', self::STATUS_PESANAN_AKTIF)
                ->exists();
        })->values();
    }

    public function index(Request $request)
    {
        $jadwalTerpakaiIds = $this->getJadwalTerpakaiIds();

        $collection = Konselor::where('status_verifikasi', 'disetujui')
            ->whereHas('user', fn ($q) => $q->where('status', 'aktif'))
            ->with(['user', 'jadwalKonsultasis' => function ($query) use ($jadwalTerpakaiIds) {
                $query->whereDate('tanggal', '>=', now()->toDateString())
                      ->where('status', 'tersedia')
                      ->whereNotIn('id', $jadwalTerpakaiIds)
                      ->orderBy('tanggal', 'asc')
                      ->orderBy('jam_mulai', 'asc');
            }])
            ->get();

        $collection->each(function ($konselor) {
            $konselor->setRelation(
                'jadwalKonsultasis',
                $this->filterJadwalAktif($konselor->jadwalKonsultasis ?? collect())
            );
        });

        // 1. Filter Pencarian (Nama atau Keahlian)
        if ($request->filled('search')) {
            $search = mb_strtolower($request->search);
            $collection = $collection->filter(function ($k) use ($search) {
                $nama = mb_strtolower($k->user->nama ?? $k->user->name ?? $k->nama ?? '');
                $keahlian = mb_strtolower(is_array($k->spesialisasi) ? implode(' ', $k->spesialisasi) : ($k->spesialisasi ?? $k->bidang_keahlian ?? ''));
                return str_contains($nama, $search) || str_contains($keahlian, $search);
            });
        }

        // 2. Filter Bidang Keahlian
        if ($request->filled('keahlian')) {
            $keahlian = mb_strtolower($request->keahlian);
            $collection = $collection->filter(function ($k) use ($keahlian) {
                $raw = mb_strtolower(is_array($k->spesialisasi) ? implode(' ', $k->spesialisasi) : ($k->spesialisasi ?? $k->bidang_keahlian ?? ''));
                return str_contains($raw, $keahlian);
            });
        }

        // 3. Filter Rentang Tarif
        if ($request->filled('tarif')) {
            $collection = $collection->filter(function ($k) use ($request) {
                $tarif = (int) ($k->tarif ?? $k->biaya_konsultasi ?? $k->harga ?? 150000);
                return match ($request->tarif) {
                    'under_150' => $tarif < 150000,
                    '150_200'   => $tarif >= 150000 && $tarif <= 200000,
                    'above_200' => $tarif > 200000,
                    default     => true,
                };
            });
        }

        // 4. Filter Ketersediaan Jadwal (selama masih ada jadwal tersedia & belum terbooking)
        if ($request->filled('ketersediaan')) {
            $collection = $collection->filter(function ($k) use ($request) {
                if ($request->ketersediaan === 'tersedia') {
                    return $k->jadwalKonsultasis->isNotEmpty();
                }
                if ($request->ketersediaan === 'hari_ini') {
                    return $k->jadwalKonsultasis->contains(fn ($j) => $j->tanggal == now()->toDateString());
                }
                return true;
            });
        }

        // 5. Pengurutan (Sorting)
        $sort = $request->get('sort', 'jadwal_terdekat');
        if ($sort === 'tarif_terendah') {
            $collection = $collection->sortBy(fn ($k) => (int) ($k->tarif ?? $k->biaya_konsultasi ?? $k->harga ?? 150000));
        } elseif ($sort === 'tarif_tertinggi') {
            $collection = $collection->sortByDesc(fn ($k) => (int) ($k->tarif ?? $k->biaya_konsultasi ?? $k->harga ?? 150000));
        } else {
            $collection = $collection->sortBy(function ($k) {
                $first = $k->jadwalKonsultasis->first();
                return $first ? ($first->tanggal . ' ' . $first->jam_mulai) : '9999-12-31 23:59:59';
            });
        }

        $perPage = 6;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $konsolors = new LengthAwarePaginator(
            $collection->forPage($currentPage, $perPage)->values(),
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('konselor.index', compact('konsolors'));
    }

    public function pilihJadwal(Konselor $konselor)
    {
        abort_unless(
            $konselor->status_verifikasi === 'disetujui' &&
            $konselor->user &&
            $konselor->user->status === 'aktif',
            404
        );

        $jadwalTerpakaiIds = $this->getJadwalTerpakaiIds();

        $konselor->load(['user', 'jadwalKonsultasis' => function ($query) use ($jadwalTerpakaiIds) {
            $query->whereDate('tanggal', '>=', now()->toDateString())
                  ->where('status', 'tersedia')
                  ->whereNotIn('id', $jadwalTerpakaiIds)
                  ->orderBy('tanggal', 'asc')
                  ->orderBy('jam_mulai', 'asc');
        }]);

        $konselor->setRelation(
            'jadwalKonsultasis',
            $this->filterJadwalAktif($konselor->jadwalKonsultasis ?? collect())
        );

        return view('konsultasi.jadwal', compact('konselor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwal_konsultasis,id',
        ]);

        try {
            $pemesanan = DB::transaction(function () use ($request) {
                $jadwal = JadwalKonsultasi::with('konselor.user')
                    ->where('id', $request->jadwal_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $jadwal->konselor?->user || $jadwal->konselor->user->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Konselor ini sedang tidak tersedia.',
                    ]);
                }

                if (now()->greaterThanOrEqualTo($this->getWaktuBerakhirSlot($jadwal))) {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Sesi jadwal konsultasi ini sudah selesai/berakhir.',
                    ]);
                }

                $sudahAdaPesananAktif = Pemesanan::where('jadwal_id', $jadwal->id)
                    ->whereIn('status', self::STATUS_PESANAN_AKTIF)
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAdaPesananAktif || strtolower((string) $jadwal->status) !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Maaf, slot jadwal ini sudah dibooking oleh pengguna lain.',
                    ]);
                }

                $tarifKonselor = $jadwal->konselor->tarif ?? $jadwal->konselor->harga ?? 150000;

                $pesananBaru = Pemesanan::create([
                    'user_id' => Auth::id(),
                    'jadwal_id' => $jadwal->id,
                    'status' => 'menunggu_pembayaran',
                    'total_biaya' => $tarifKonselor,
                ]);

                $jadwal->update(['status' => 'terpesan']);

                return $pesananBaru;
            });

            return redirect()->route('konsultasi.tagihan', $pemesanan->id)
                             ->with('success', 'Pemesanan konsultasi berhasil dibuat. Silakan lakukan pembayaran.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function showTagihan($id)
    {
        $pemesanan = Pemesanan::with(['jadwal.konselor.user', 'user'])->findOrFail($id);

        return view('pengguna.konsultasi.tagihan', compact('pemesanan'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string|in:Transfer Bank,E-Wallet',
            'jenis_bank' => 'required_if:metode_pembayaran,Transfer Bank|nullable|string',
            'no_rekening' => 'required_if:metode_pembayaran,Transfer Bank|nullable|string',
            'jenis_ewallet' => 'required_if:metode_pembayaran,E-Wallet|nullable|string',
            'no_ewallet' => 'required_if:metode_pembayaran,E-Wallet|nullable|string',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);
        abort_unless($pemesanan->user_id === Auth::id(), 403);

        if ($pemesanan->status_pembayaran === 'lunas') {
            return redirect()->route('konsultasi.tagihan', $pemesanan->id);
        }

        $detailMetode = $request->metode_pembayaran;
        if ($request->metode_pembayaran === 'Transfer Bank') {
            $detailMetode = "Transfer Bank ({$request->jenis_bank} - No. Rek: {$request->no_rekening})";
        } elseif ($request->metode_pembayaran === 'E-Wallet') {
            $detailMetode = "E-Wallet ({$request->jenis_ewallet} - No: {$request->no_ewallet})";
        }

        $pemesanan->update([
            'status' => 'terkonfirmasi',
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => $detailMetode,
        ]);

        // Catat pembayaran agar masuk ke pendapatan di dashboard admin
        \App\Models\Pembayaran::updateOrCreate(
            ['pemesanan_id' => $pemesanan->id],
            [
                'no_invoice'  => 'INV-' . str_pad((string) $pemesanan->id, 5, '0', STR_PAD_LEFT),
                'jumlah'      => $pemesanan->total_biaya,
                'metode'      => $request->metode_pembayaran,
                'status'      => 'berhasil',
                'waktu_bayar' => now(),
            ]
        );

        \App\Models\Konsultasi::firstOrCreate(
            ['pemesanan_id' => $pemesanan->id],
            [
                'tanggal_konsultasi' => $pemesanan->jadwalKonsultasi?->tanggal ?? $pemesanan->jadwal?->tanggal,
                'jam_konsultasi'     => $pemesanan->jadwalKonsultasi?->jam_mulai ?? $pemesanan->jadwal?->jam_mulai,
                'status'             => 'terjadwal',
            ]
        );

        return redirect()->route('konsultasi.tagihan', $pemesanan->id)
                         ->with('pembayaran_berhasil', true);
    }
}
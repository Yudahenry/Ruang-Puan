<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instansi;
use App\Models\InstansiWilayah;
use App\Models\User;
use App\Models\WilayahKota;
use App\Models\WilayahProvinsi;
use App\Models\WilayahKecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminInstansiController extends Controller
{
    public function index(Request $request)
    {
        $query = Instansi::with(['user', 'wilayahs'])->withCount('penugasans');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('email_kontak', 'like', "%{$q}%")
                  ->orWhere('nama_pic', 'like', "%{$q}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        $instansis = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'    => Instansi::count(),
            'aktif'    => Instansi::where('status_verifikasi', 'aktif')->count(),
            'nonaktif' => Instansi::where('status_verifikasi', 'nonaktif')->count(),
            'menunggu' => Instansi::where('status_verifikasi', 'menunggu')->count(),
        ];

        return view('admin.instansi.index', compact('instansis', 'stats'));
    }

    public function create()
    {
        $provinsis = WilayahProvinsi::orderBy('nama')->get();
        $kotas = WilayahKota::orderBy('nama')->get();
        return view('admin.instansi.create', compact('provinsis', 'kotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_akun'         => ['required', 'string', 'max:150'],
            'email'             => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password'          => ['nullable', 'string', 'min:8'],
            'nama_instansi'     => ['required', 'string', 'max:150'],
            'jenis'             => ['required', 'in:unit_ppa,uptd_ppa,dinas_pppa,lbh,rumah_sakit,lainnya'],
            'alamat'            => ['nullable', 'string', 'max:500'],
            'no_telepon'        => ['nullable', 'string', 'max:50'],
            'email_kontak'      => ['nullable', 'email', 'max:150'],
            'jam_layanan'       => ['nullable', 'string', 'max:100'],
            'nama_pic'          => ['nullable', 'string', 'max:150'],
            'status_verifikasi' => ['required', 'in:aktif,menunggu,nonaktif'],
            'cakupan_kota'      => ['nullable', 'array'],
            'cakupan_kota.*'    => ['exists:wilayah_kotas,kode'],
            'cakupan_kecamatan' => ['nullable', 'array'],
            'cakupan_kecamatan.*'=> ['exists:wilayah_kecamatans,kode'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $plainPassword = $validated['password'] ?: 'Instansi123#';

            $user = User::create([
                'nama'              => $validated['nama_akun'],
                'email'             => $validated['email'],
                'password'          => Hash::make($plainPassword),
                'role'              => 'instansi',
                'status'            => $validated['status_verifikasi'] === 'aktif' ? 'aktif' : 'nonaktif',
                'email_verified_at' => now(),
            ]);

            $instansi = Instansi::create([
                'user_id'           => $user->id,
                'nama'              => $validated['nama_instansi'],
                'jenis'             => $validated['jenis'],
                'alamat'            => $validated['alamat'] ?? null,
                'no_telepon'        => $validated['no_telepon'] ?? null,
                'email_kontak'      => $validated['email_kontak'] ?? $validated['email'],
                'jam_layanan'       => $validated['jam_layanan'] ?? 'Senin - Jumat 08.00 - 16.00 WIB',
                'nama_pic'          => $validated['nama_pic'] ?? null,
                'status_verifikasi' => $validated['status_verifikasi'],
            ]);

            // Simpan cakupan wilayah kota
            if (!empty($validated['cakupan_kota'])) {
                foreach ($validated['cakupan_kota'] as $kotaKode) {
                    InstansiWilayah::firstOrCreate([
                        'instansi_id'  => $instansi->id,
                        'level'        => 'kota',
                        'wilayah_kode' => $kotaKode,
                    ]);
                }
            }

            // Simpan cakupan wilayah kecamatan
            if (!empty($validated['cakupan_kecamatan'])) {
                foreach ($validated['cakupan_kecamatan'] as $kecKode) {
                    InstansiWilayah::firstOrCreate([
                        'instansi_id'  => $instansi->id,
                        'level'        => 'kecamatan',
                        'wilayah_kode' => $kecKode,
                    ]);
                }
            }
        });

        return redirect()->route('admin.instansi.index')
                         ->with('success', 'Instansi mitra dan akun pengelola berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $instansi = Instansi::with(['user', 'wilayahs'])->findOrFail($id);
        $provinsis = WilayahProvinsi::orderBy('nama')->get();
        $kotas = WilayahKota::orderBy('nama')->get();
        $selectedKotas = $instansi->wilayahs->where('level', 'kota')->pluck('wilayah_kode')->toArray();
        $selectedKecamatans = $instansi->wilayahs->where('level', 'kecamatan')->pluck('wilayah_kode')->toArray();

        return view('admin.instansi.edit', compact('instansi', 'provinsis', 'kotas', 'selectedKotas', 'selectedKecamatans'));
    }

    public function update(Request $request, $id)
    {
        $instansi = Instansi::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nama_akun'         => ['required', 'string', 'max:150'],
            'email'             => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($instansi->user_id)],
            'password'          => ['nullable', 'string', 'min:8'],
            'nama_instansi'     => ['required', 'string', 'max:150'],
            'jenis'             => ['required', 'in:unit_ppa,uptd_ppa,dinas_pppa,lbh,rumah_sakit,lainnya'],
            'alamat'            => ['nullable', 'string', 'max:500'],
            'no_telepon'        => ['nullable', 'string', 'max:50'],
            'email_kontak'      => ['nullable', 'email', 'max:150'],
            'jam_layanan'       => ['nullable', 'string', 'max:100'],
            'nama_pic'          => ['nullable', 'string', 'max:150'],
            'status_verifikasi' => ['required', 'in:aktif,menunggu,nonaktif'],
            'cakupan_kota'      => ['nullable', 'array'],
            'cakupan_kota.*'    => ['exists:wilayah_kotas,kode'],
            'cakupan_kecamatan' => ['nullable', 'array'],
            'cakupan_kecamatan.*'=> ['exists:wilayah_kecamatans,kode'],
        ]);

        DB::transaction(function () use ($validated, $instansi) {
            $userUpdate = [
                'nama'   => $validated['nama_akun'],
                'email'  => $validated['email'],
                'status' => $validated['status_verifikasi'] === 'aktif' ? 'aktif' : 'nonaktif',
            ];

            if (!empty($validated['password'])) {
                $userUpdate['password'] = Hash::make($validated['password']);
            }

            $instansi->user->update($userUpdate);

            $instansi->update([
                'nama'              => $validated['nama_instansi'],
                'jenis'             => $validated['jenis'],
                'alamat'            => $validated['alamat'] ?? null,
                'no_telepon'        => $validated['no_telepon'] ?? null,
                'email_kontak'      => $validated['email_kontak'] ?? null,
                'jam_layanan'       => $validated['jam_layanan'] ?? null,
                'nama_pic'          => $validated['nama_pic'] ?? null,
                'status_verifikasi' => $validated['status_verifikasi'],
            ]);

            // Sinkronisasi wilayah cakupan
            InstansiWilayah::where('instansi_id', $instansi->id)->delete();

            if (!empty($validated['cakupan_kota'])) {
                foreach ($validated['cakupan_kota'] as $kotaKode) {
                    InstansiWilayah::create([
                        'instansi_id'  => $instansi->id,
                        'level'        => 'kota',
                        'wilayah_kode' => $kotaKode,
                    ]);
                }
            }

            if (!empty($validated['cakupan_kecamatan'])) {
                foreach ($validated['cakupan_kecamatan'] as $kecKode) {
                    InstansiWilayah::create([
                        'instansi_id'  => $instansi->id,
                        'level'        => 'kecamatan',
                        'wilayah_kode' => $kecKode,
                    ]);
                }
            }
        });

        return redirect()->route('admin.instansi.index')
                         ->with('success', 'Data instansi mitra berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $instansi = Instansi::with('user')->findOrFail($id);

        $newStatus = $instansi->status_verifikasi === 'aktif' ? 'nonaktif' : 'aktif';

        DB::transaction(function () use ($instansi, $newStatus) {
            $instansi->update(['status_verifikasi' => $newStatus]);
            if ($instansi->user) {
                $instansi->user->update(['status' => $newStatus === 'aktif' ? 'aktif' : 'nonaktif']);
            }
        });

        return back()->with('success', "Status instansi {$instansi->nama} berhasil diubah menjadi {$newStatus}.");
    }

    public function destroy($id)
    {
        $instansi = Instansi::with('user')->findOrFail($id);
        $user = $instansi->user;

        DB::transaction(function () use ($instansi, $user) {
            $instansi->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.instansi.index')
                         ->with('success', 'Instansi mitra dan akun pengelola berhasil dihapus.');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Instansi;
use App\Models\InstansiWilayah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InstansiKeEmpatSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'pusat.pelayanan.terpadu@ruangpuan.test'],
            [
                'nama' => 'Pusat Pelayanan Terpadu PPA',
                'password' => Hash::make('password123'),
                'role' => 'instansi',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        $instansi = Instansi::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama' => 'Pusat Pelayanan Terpadu Perlindungan Perempuan dan Anak (P2TP2A)',
                'jenis' => 'uptd_ppa',
                'alamat' => 'Jl. Raya Pasar Minggu No. 10, Jakarta Selatan',
                'no_telepon' => '021-7990004',
                'email_kontak' => 'pusat.pelayanan.terpadu@ruangpuan.test',
                'jam_layanan' => 'Senin - Jumat 08.00 - 16.00 WIB',
                'nama_pic' => 'Ibu Dewi Lestari, S.Psi.',
                'status_verifikasi' => 'aktif',
            ]
        );

        // Wilayah sama dengan instansi lain supaya bisa dites saat laporan ditolak berkali-kali
        foreach (['3171', '3173', '3172'] as $kotaKode) {
            InstansiWilayah::firstOrCreate([
                'instansi_id' => $instansi->id,
                'level' => 'kota',
                'wilayah_kode' => $kotaKode,
            ]);
        }
    }
}

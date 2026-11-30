<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Instansi;
use App\Models\InstansiWilayah;
use Illuminate\Support\Facades\Hash;

class InstansiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Instansi 1: UPTD PPA DKI Jakarta (Cakupan Tingkat Kota se-Jakarta)
        $user1 = User::updateOrCreate(
            ['email' => 'uptd.ppa.jakarta@ruangpuan.test'],
            [
                'nama' => 'UPTD PPA DKI Jakarta',
                'password' => Hash::make('password123'),
                'role' => 'instansi',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        $instansi1 = Instansi::updateOrCreate(
            ['user_id' => $user1->id],
            [
                'nama' => 'UPTD PPA Provinsi DKI Jakarta',
                'jenis' => 'uptd_ppa',
                'alamat' => 'Jl. Kademangan No. 1, Jakarta Pusat',
                'no_telepon' => '021-3840001',
                'email_kontak' => 'uptd.ppa.jakarta@ruangpuan.test',
                'jam_layanan' => 'Senin - Jumat 08.00 - 16.00 WIB (Layanan Aduan 24 Jam)',
                'nama_pic' => 'Ibu Rahayu Wijayanti, S.Sos.',
                'status_verifikasi' => 'aktif',
            ]
        );

        // Cakupan Kota Jakarta Selatan, Jakarta Pusat, Jakarta Timur
        foreach (['3171', '3173', '3172'] as $kotaKode) {
            InstansiWilayah::firstOrCreate([
                'instansi_id' => $instansi1->id,
                'level' => 'kota',
                'wilayah_kode' => $kotaKode,
            ]);
        }

        // 2. Instansi 2: Unit PPA Polrestabes Bandung (Cakupan Kota Bandung & Kecamatan Coblong)
        $user2 = User::updateOrCreate(
            ['email' => 'unitppa.bandung@ruangpuan.test'],
            [
                'nama' => 'Unit PPA Polrestabes Bandung',
                'password' => Hash::make('password123'),
                'role' => 'instansi',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        $instansi2 = Instansi::updateOrCreate(
            ['user_id' => $user2->id],
            [
                'nama' => 'Unit PPA Satreskrim Polrestabes Bandung',
                'jenis' => 'unit_ppa',
                'alamat' => 'Jl. Jawa No. 1, Babakan Ciamis, Sumur Bandung, Kota Bandung',
                'no_telepon' => '022-4203500',
                'email_kontak' => 'unitppa.bandung@ruangpuan.test',
                'jam_layanan' => '24 Jam Setiap Hari',
                'nama_pic' => 'AKP Siti Nurhaliza, S.H.',
                'status_verifikasi' => 'aktif',
            ]
        );

        // Cakupan Kota Bandung & Kecamatan spesifik Coblong
        InstansiWilayah::firstOrCreate([
            'instansi_id' => $instansi2->id,
            'level' => 'kota',
            'wilayah_kode' => '3273',
        ]);
        InstansiWilayah::firstOrCreate([
            'instansi_id' => $instansi2->id,
            'level' => 'kecamatan',
            'wilayah_kode' => '327301',
        ]);

        // 3. Instansi 3: LBH APIK Jakarta (Cakupan Spesifik Kecamatan Tebet & Menteng)
        $user3 = User::updateOrCreate(
            ['email' => 'lbh.apik@ruangpuan.test'],
            [
                'nama' => 'LBH APIK Jakarta',
                'password' => Hash::make('password123'),
                'role' => 'instansi',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        $instansi3 = Instansi::updateOrCreate(
            ['user_id' => $user3->id],
            [
                'nama' => 'LBH APIK Jakarta (Bantuan Hukum Perempuan)',
                'jenis' => 'lbh',
                'alamat' => 'Jl. Raya Condet No. 5 Gang Kalilio, Kramat Jati, Jakarta Timur',
                'no_telepon' => '021-87793395',
                'email_kontak' => 'lbh.apik@ruangpuan.test',
                'jam_layanan' => 'Senin - Jumat 09.00 - 17.00 WIB',
                'nama_pic' => 'Siti Mazuma, S.H.',
                'status_verifikasi' => 'aktif',
            ]
        );

        // Cakupan Kecamatan Tebet (317101) & Menteng (317306)
        foreach (['317101', '317306'] as $kecKode) {
            InstansiWilayah::firstOrCreate([
                'instansi_id' => $instansi3->id,
                'level' => 'kecamatan',
                'wilayah_kode' => $kecKode,
            ]);
        }
    }
}

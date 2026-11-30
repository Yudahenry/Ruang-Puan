<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data 38 Provinsi di Indonesia
        $provinsis = [
            ['kode' => '11', 'nama' => 'Aceh'],
            ['kode' => '12', 'nama' => 'Sumatera Utara'],
            ['kode' => '13', 'nama' => 'Sumatera Barat'],
            ['kode' => '14', 'nama' => 'Riau'],
            ['kode' => '15', 'nama' => 'Jambi'],
            ['kode' => '16', 'nama' => 'Sumatera Selatan'],
            ['kode' => '17', 'nama' => 'Bengkulu'],
            ['kode' => '18', 'nama' => 'Lampung'],
            ['kode' => '19', 'nama' => 'Kepulauan Bangka Belitung'],
            ['kode' => '21', 'nama' => 'Kepulauan Riau'],
            ['kode' => '31', 'nama' => 'DKI Jakarta'],
            ['kode' => '32', 'nama' => 'Jawa Barat'],
            ['kode' => '33', 'nama' => 'Jawa Tengah'],
            ['kode' => '34', 'nama' => 'DI Yogyakarta'],
            ['kode' => '35', 'nama' => 'Jawa Timur'],
            ['kode' => '36', 'nama' => 'Banten'],
            ['kode' => '51', 'nama' => 'Bali'],
            ['kode' => '52', 'nama' => 'Nusa Tenggara Barat'],
            ['kode' => '53', 'nama' => 'Nusa Tenggara Timur'],
            ['kode' => '61', 'nama' => 'Kalimantan Barat'],
            ['kode' => '62', 'nama' => 'Kalimantan Tengah'],
            ['kode' => '63', 'nama' => 'Kalimantan Selatan'],
            ['kode' => '64', 'nama' => 'Kalimantan Timur'],
            ['kode' => '65', 'nama' => 'Kalimantan Utara'],
            ['kode' => '71', 'nama' => 'Sulawesi Utara'],
            ['kode' => '72', 'nama' => 'Sulawesi Tengah'],
            ['kode' => '73', 'nama' => 'Sulawesi Selatan'],
            ['kode' => '74', 'nama' => 'Sulawesi Tenggara'],
            ['kode' => '75', 'nama' => 'Gorontalo'],
            ['kode' => '76', 'nama' => 'Sulawesi Barat'],
            ['kode' => '81', 'nama' => 'Maluku'],
            ['kode' => '82', 'nama' => 'Maluku Utara'],
            ['kode' => '91', 'nama' => 'Papua'],
            ['kode' => '92', 'nama' => 'Papua Barat'],
            ['kode' => '93', 'nama' => 'Papua Selatan'],
            ['kode' => '94', 'nama' => 'Papua Tengah'],
            ['kode' => '95', 'nama' => 'Papua Pegunungan'],
            ['kode' => '96', 'nama' => 'Papua Barat Daya'],
        ];

        foreach ($provinsis as $prov) {
            DB::table('wilayah_provinsis')->updateOrInsert(
                ['kode' => $prov['kode']],
                ['nama' => $prov['nama'], 'updated_at' => now(), 'created_at' => now()]
            );
        }

        // 2. Data Kota / Kabupaten Representatif & Lengkap
        $kotas = [
            // DKI Jakarta (31)
            ['kode' => '3171', 'provinsi_kode' => '31', 'nama' => 'Kota Jakarta Selatan'],
            ['kode' => '3172', 'provinsi_kode' => '31', 'nama' => 'Kota Jakarta Timur'],
            ['kode' => '3173', 'provinsi_kode' => '31', 'nama' => 'Kota Jakarta Pusat'],
            ['kode' => '3174', 'provinsi_kode' => '31', 'nama' => 'Kota Jakarta Barat'],
            ['kode' => '3175', 'provinsi_kode' => '31', 'nama' => 'Kota Jakarta Utara'],
            ['kode' => '3101', 'provinsi_kode' => '31', 'nama' => 'Kabupaten Kepulauan Seribu'],

            // Jawa Barat (32)
            ['kode' => '3273', 'provinsi_kode' => '32', 'nama' => 'Kota Bandung'],
            ['kode' => '3275', 'provinsi_kode' => '32', 'nama' => 'Kota Bekasi'],
            ['kode' => '3276', 'provinsi_kode' => '32', 'nama' => 'Kota Depok'],
            ['kode' => '3271', 'provinsi_kode' => '32', 'nama' => 'Kota Bogor'],
            ['kode' => '3204', 'provinsi_kode' => '32', 'nama' => 'Kabupaten Bandung'],
            ['kode' => '3201', 'provinsi_kode' => '32', 'nama' => 'Kabupaten Bogor'],
            ['kode' => '3216', 'provinsi_kode' => '32', 'nama' => 'Kabupaten Bekasi'],

            // Jawa Timur (35)
            ['kode' => '3578', 'provinsi_kode' => '35', 'nama' => 'Kota Surabaya'],
            ['kode' => '3573', 'provinsi_kode' => '35', 'nama' => 'Kota Malang'],
            ['kode' => '3515', 'provinsi_kode' => '35', 'nama' => 'Kabupaten Sidoarjo'],

            // Jawa Tengah (33)
            ['kode' => '3374', 'provinsi_kode' => '33', 'nama' => 'Kota Semarang'],
            ['kode' => '3372', 'provinsi_kode' => '33', 'nama' => 'Kota Surakarta'],

            // DI Yogyakarta (34)
            ['kode' => '3471', 'provinsi_kode' => '34', 'nama' => 'Kota Yogyakarta'],
            ['kode' => '3404', 'provinsi_kode' => '34', 'nama' => 'Kabupaten Sleman'],
            ['kode' => '3402', 'provinsi_kode' => '34', 'nama' => 'Kabupaten Bantul'],

            // Banten (36)
            ['kode' => '3674', 'provinsi_kode' => '36', 'nama' => 'Kota Tangerang Selatan'],
            ['kode' => '3671', 'provinsi_kode' => '36', 'nama' => 'Kota Tangerang'],

            // Bali (51)
            ['kode' => '5171', 'provinsi_kode' => '51', 'nama' => 'Kota Denpasar'],
            ['kode' => '5103', 'provinsi_kode' => '51', 'nama' => 'Kabupaten Badung'],

            // Sumatera Utara (12)
            ['kode' => '1271', 'provinsi_kode' => '12', 'nama' => 'Kota Medan'],
            ['kode' => '1212', 'provinsi_kode' => '12', 'nama' => 'Kabupaten Deli Serdang'],

            // Sulawesi Selatan (73)
            ['kode' => '7371', 'provinsi_kode' => '73', 'nama' => 'Kota Makassar'],
        ];

        foreach ($kotas as $kota) {
            DB::table('wilayah_kotas')->updateOrInsert(
                ['kode' => $kota['kode']],
                [
                    'provinsi_kode' => $kota['provinsi_kode'],
                    'nama' => $kota['nama'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        // 3. Data Kecamatan Detail untuk Pemetaan Presisi
        $kecamatans = [
            // Jakarta Selatan (3171)
            ['kode' => '317101', 'kota_kode' => '3171', 'nama' => 'Tebet'],
            ['kode' => '317102', 'kota_kode' => '3171', 'nama' => 'Setiabudi'],
            ['kode' => '317103', 'kota_kode' => '3171', 'nama' => 'Mampang Prapatan'],
            ['kode' => '317104', 'kota_kode' => '3171', 'nama' => 'Pasar Minggu'],
            ['kode' => '317105', 'kota_kode' => '3171', 'nama' => 'Kebayoran Lama'],
            ['kode' => '317106', 'kota_kode' => '3171', 'nama' => 'Cilandak'],
            ['kode' => '317107', 'kota_kode' => '3171', 'nama' => 'Kebayoran Baru'],
            ['kode' => '317108', 'kota_kode' => '3171', 'nama' => 'Pancoran'],
            ['kode' => '317109', 'kota_kode' => '3171', 'nama' => 'Jagakarsa'],
            ['kode' => '317110', 'kota_kode' => '3171', 'nama' => 'Pesanggrahan'],

            // Jakarta Pusat (3173)
            ['kode' => '317301', 'kota_kode' => '3173', 'nama' => 'Gambir'],
            ['kode' => '317302', 'kota_kode' => '3173', 'nama' => 'Sawah Besar'],
            ['kode' => '317303', 'kota_kode' => '3173', 'nama' => 'Kemayoran'],
            ['kode' => '317304', 'kota_kode' => '3173', 'nama' => 'Senen'],
            ['kode' => '317305', 'kota_kode' => '3173', 'nama' => 'Cempaka Putih'],
            ['kode' => '317306', 'kota_kode' => '3173', 'nama' => 'Menteng'],
            ['kode' => '317307', 'kota_kode' => '3173', 'nama' => 'Tanah Abang'],
            ['kode' => '317308', 'kota_kode' => '3173', 'nama' => 'Johar Baru'],

            // Jakarta Timur (3172)
            ['kode' => '317201', 'kota_kode' => '3172', 'nama' => 'Matraman'],
            ['kode' => '317202', 'kota_kode' => '3172', 'nama' => 'Pulo Gadung'],
            ['kode' => '317203', 'kota_kode' => '3172', 'nama' => 'Jatinegara'],
            ['kode' => '317204', 'kota_kode' => '3172', 'nama' => 'Kramat Jati'],
            ['kode' => '317205', 'kota_kode' => '3172', 'nama' => 'Pasar Rebo'],

            // Kota Bandung (3273)
            ['kode' => '327301', 'kota_kode' => '3273', 'nama' => 'Coblong'],
            ['kode' => '327302', 'kota_kode' => '3273', 'nama' => 'Sukasari'],
            ['kode' => '327303', 'kota_kode' => '3273', 'nama' => 'Cicendo'],
            ['kode' => '327304', 'kota_kode' => '3273', 'nama' => 'Sumur Bandung'],
            ['kode' => '327305', 'kota_kode' => '3273', 'nama' => 'Lengkong'],
            ['kode' => '327306', 'kota_kode' => '3273', 'nama' => 'Batununggal'],

            // Kota Surabaya (3578)
            ['kode' => '357801', 'kota_kode' => '3578', 'nama' => 'Wonokromo'],
            ['kode' => '357802', 'kota_kode' => '3578', 'nama' => 'Gubeng'],
            ['kode' => '357803', 'kota_kode' => '3578', 'nama' => 'Tegalsari'],
            ['kode' => '357804', 'kota_kode' => '3578', 'nama' => 'Genteng'],
            ['kode' => '357805', 'kota_kode' => '3578', 'nama' => 'Sukolilo'],

            // Kota Yogyakarta (3471)
            ['kode' => '347101', 'kota_kode' => '3471', 'nama' => 'Danurejan'],
            ['kode' => '347102', 'kota_kode' => '3471', 'nama' => 'Gedongtengen'],
            ['kode' => '347103', 'kota_kode' => '3471', 'nama' => 'Gondokusuman'],
            ['kode' => '347104', 'kota_kode' => '3471', 'nama' => 'Kraton'],
            ['kode' => '347105', 'kota_kode' => '3471', 'nama' => 'Malioboro / Ngampilan'],

            // Kota Denpasar (5171)
            ['kode' => '517101', 'kota_kode' => '5171', 'nama' => 'Denpasar Selatan'],
            ['kode' => '517102', 'kota_kode' => '5171', 'nama' => 'Denpasar Timur'],
            ['kode' => '517103', 'kota_kode' => '5171', 'nama' => 'Denpasar Barat'],
            ['kode' => '517104', 'kota_kode' => '5171', 'nama' => 'Denpasar Utara'],
        ];

        foreach ($kecamatans as $kec) {
            DB::table('wilayah_kecamatans')->updateOrInsert(
                ['kode' => $kec['kode']],
                [
                    'kota_kode' => $kec['kota_kode'],
                    'nama' => $kec['nama'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}

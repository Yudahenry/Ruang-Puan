<?php

namespace App\Http\Controllers;

use App\Models\WilayahKecamatan;
use App\Models\WilayahKota;
use App\Models\WilayahProvinsi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function provinsi(): JsonResponse
    {
        $provinsis = WilayahProvinsi::orderBy('nama')->get(['kode', 'nama']);
        return response()->json($provinsis);
    }

    public function kota(Request $request): JsonResponse
    {
        $provinsiKode = $request->query('provinsi_kode');

        $query = WilayahKota::query();
        if ($provinsiKode) {
            $query->where('provinsi_kode', $provinsiKode);
        }

        $kotas = $query->orderBy('nama')->get(['kode', 'provinsi_kode', 'nama']);
        return response()->json($kotas);
    }

    public function kecamatan(Request $request): JsonResponse
    {
        $kotaKode = $request->query('kota_kode');

        $query = WilayahKecamatan::query();
        if ($kotaKode) {
            $query->where('kota_kode', $kotaKode);
        }

        $kecamatans = $query->orderBy('nama')->get(['kode', 'kota_kode', 'nama']);
        return response()->json($kecamatans);
    }
}

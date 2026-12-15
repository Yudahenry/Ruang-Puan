<?php

namespace App\Http\Controllers\Konselor;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KesimpulanController extends Controller
{
    public function simpan(Request $request, int $id)
    {
        // Hanya konselor pemilik sesi yang boleh menulis kesimpulan
        $konsultasi = Konsultasi::whereHas('pemesanan.jadwalKonsultasi.konselor', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        if ($konsultasi->status_efektif !== 'selesai') {
            return back()->with('error', 'Kesimpulan hanya bisa ditulis setelah sesi selesai.');
        }

        $validator = Validator::make($request->all(), [
            'gambaran_kondisi'    => ['required', 'string', 'max:2000'],
            'kesimpulan'          => ['required', 'string', 'max:3000'],
            'saran_tindak_lanjut' => ['required', 'string', 'max:3000'],
            'rujukan'             => ['required', Rule::in(array_keys(Konsultasi::RUJUKAN))],
        ], [
            'gambaran_kondisi.required'    => 'Gambaran kondisi wajib diisi.',
            'kesimpulan.required'          => 'Kesimpulan wajib diisi.',
            'saran_tindak_lanjut.required' => 'Saran tindak lanjut wajib diisi.',
            'rujukan.required'             => 'Pilih salah satu pilihan rujukan.',
            'rujukan.in'                   => 'Pilihan rujukan tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'kesimpulan')
                ->withInput()
                ->with('kesimpulan_id', $konsultasi->id);
        }

        $konsultasi->update($validator->validated() + ['kesimpulan_at' => now()]);

        return back()->with('kesimpulan_ok', $konsultasi->id);
    }
}

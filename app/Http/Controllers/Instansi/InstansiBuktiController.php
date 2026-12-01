<?php

namespace App\Http\Controllers\Instansi;

use App\Http\Controllers\Controller;
use App\Models\BuktiPenanganan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InstansiBuktiController extends Controller
{
    use AuthorizesRequests;
    /**
     * Download / Stream file bukti penanganan secara aman.
     */
    public function unduh($id)
    {
        $bukti = BuktiPenanganan::with('penugasan')->findOrFail($id);

        $this->authorize('view', $bukti);

        if (!Storage::disk('local')->exists($bukti->file_path)) {
            abort(404, 'Berkas bukti penanganan tidak ditemukan di server.');
        }

        return Storage::disk('local')->download($bukti->file_path, $bukti->nama_asli);
    }
}

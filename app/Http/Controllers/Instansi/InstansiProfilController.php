<?php

namespace App\Http\Controllers\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstansiProfilController extends Controller
{
    /**
     * Tampilkan profil instansi.
     */
    public function edit()
    {
        $user = Auth::user();
        $instansi = $user->instansi()->with('wilayahCakupan')->firstOrFail();

        return view('instansi.profil', compact('user', 'instansi'));
    }

    /**
     * Update data kontak dan PIC instansi.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $instansi = $user->instansi()->firstOrFail();

        $request->validate([
            'alamat' => 'required|string|max:500',
            'no_telepon' => 'required|string|max:30',
            'email_kontak' => 'required|email|max:100',
            'jam_layanan' => 'nullable|string|max:100',
            'nama_pic' => 'required|string|max:100',
        ]);

        $instansi->update([
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'email_kontak' => $request->email_kontak,
            'jam_layanan' => $request->jam_layanan,
            'nama_pic' => $request->nama_pic,
        ]);

        return redirect()->route('instansi.profil.edit')->with('success', 'Informasi profil dan kontak operasional instansi berhasil diperbarui.');
    }
}

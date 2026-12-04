<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriEdukasi;
use App\Models\MateriEdukasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEdukasiController extends Controller
{
    public function index()
    {
        $kategoris = KategoriEdukasi::withCount('materiEdukasis')->get();
        $materis = MateriEdukasi::with(['kategoriEdukasi', 'admin.user'])->latest()->paginate(10);
        return view('admin.edukasi.index', compact('kategoris', 'materis'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_edukasis'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        KategoriEdukasi::create($request->only(['nama_kategori', 'deskripsi']));

        return redirect()->route('admin.edukasi.index')->with('success', 'Kategori edukasi berhasil ditambahkan.');
    }

    public function createMateri()
    {
        $kategoris = KategoriEdukasi::all();
        return view('admin.edukasi.create-materi', compact('kategoris'));
    }

    public function storeMateri(Request $request)
    {
        $request->validate([
            'kategori_id' => ['required', 'exists:kategori_edukasis,id'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'jenis_konten' => ['required', 'in:artikel,infografis,video'],
            'file_url' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,terbit'],
        ]);

        $adminId = null;
        if (auth()->guard('admin')->check()) {
            $adminModel = auth()->guard('admin')->user();
            $adminId = $adminModel->id ?? \App\Models\Admin::where('email', $adminModel->email)->value('id');
        } elseif (auth()->user()) {
            $adminId = auth()->user()->admin->id ?? \App\Models\Admin::where('user_id', auth()->id())->value('id');
        }

        if (!$adminId || !is_numeric($adminId)) {
            $adminId = \App\Models\Admin::value('id');
        }

        $gambar = $request->hasFile('gambar')
            ? $request->file('gambar')->store('edukasi', 'public')
            : null;

        MateriEdukasi::create([
            'kategori_id' => $request->kategori_id,
            'dikelola_oleh' => $adminId,
            'judul' => $request->judul,
            'isi' => \App\Support\HtmlBersih::bersihkan($request->isi),
            'jenis_konten' => $request->jenis_konten,
            'file_url' => $request->file_url,
            'gambar' => $gambar,
            'status' => $request->status,
            'tanggal_posting' => $request->status === 'terbit' ? now() : null,
        ]);

        return redirect()->route('admin.edukasi.index')->with('success', 'Materi edukasi berhasil dibuat.');
    }

    public function destroyMateri($id)
    {
        $materi = MateriEdukasi::findOrFail($id);
        if ($materi->gambar) {
            Storage::disk('public')->delete($materi->gambar);
        }
        $materi->delete();

        return redirect()->route('admin.edukasi.index')->with('success', 'Materi edukasi berhasil dihapus.');
    }
    public function editMateri($id)
    {
        $materi = MateriEdukasi::findOrFail($id);
        $kategoris = KategoriEdukasi::all();
        return view('admin.edukasi.edit-materi', compact('materi', 'kategoris'));
    }

    public function updateMateri(Request $request, $id)
    {
        $materi = MateriEdukasi::findOrFail($id);

        $request->validate([
            'kategori_id' => ['required', 'exists:kategori_edukasis,id'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'jenis_konten' => ['required', 'in:artikel,infografis,video'],
            'file_url' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,terbit'],
        ]);

        $gambar = $materi->gambar;
        $fileUrl = $request->file_url;

        if ($request->hasFile('gambar')) {
            if ($gambar) {
                Storage::disk('public')->delete($gambar);
            }
            $gambar = $request->file('gambar')->store('edukasi', 'public');
        } elseif ($request->boolean('hapus_gambar')) {
            if ($gambar) {
                Storage::disk('public')->delete($gambar);
            }
            $gambar = null;
            if ($fileUrl && preg_match('/\.(jpe?g|png|webp|gif|avif)(\?.*)?$/i', $fileUrl)) {
                $fileUrl = null;
            }
        }

        $materi->update([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'isi' => \App\Support\HtmlBersih::bersihkan($request->isi),
            'jenis_konten' => $request->jenis_konten,
            'file_url' => $fileUrl,
            'gambar' => $gambar,
            'status' => $request->status,
            'tanggal_posting' => $request->status === 'terbit' ? ($materi->tanggal_posting ?? now()) : null,
        ]);

        return redirect()->route('admin.edukasi.index')->with('success', 'Materi edukasi berhasil diperbarui.');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriEdukasi extends Model
{
    protected $table = 'materi_edukasis';

    protected $fillable = [
        'kategori_id',
        'dikelola_oleh',
        'judul',
        'isi',
        'jenis_konten',
        'file_url',
        'gambar',
        'status',
        'tanggal_posting',
    ];

    public function kategoriEdukasi()
    {
        return $this->belongsTo(KategoriEdukasi::class, 'kategori_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'dikelola_oleh');
    }

    /**
     * URL gambar sampul: gambar yang diunggah admin, atau (untuk data lama)
     * tautan file_url yang berupa gambar. Null jika materi belum punya gambar.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar) {
            return asset('storage/' . ltrim($this->gambar, '/'));
        }

        if ($this->file_url && preg_match('/\.(jpe?g|png|webp|gif|avif)(\?.*)?$/i', $this->file_url)) {
            return $this->file_url;
        }

        return null;
    }
}

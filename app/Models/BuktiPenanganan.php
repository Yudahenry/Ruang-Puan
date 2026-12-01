<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuktiPenanganan extends Model
{
    protected $table = 'bukti_penanganans';

    protected $fillable = [
        'penugasan_id',
        'file_path',
        'nama_asli',
        'keterangan',
        'status_verifikasi',
        'diverifikasi_oleh',
        'catatan_admin',
    ];

    public function penugasan()
    {
        return $this->belongsTo(PenugasanLaporan::class, 'penugasan_id');
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function isImage(): bool
    {
        $ext = strtolower(pathinfo($this->nama_asli, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    }

    public function isPdf(): bool
    {
        $ext = strtolower(pathinfo($this->nama_asli, PATHINFO_EXTENSION));
        return $ext === 'pdf';
    }

    public function statusBadge(): string
    {
        return match ($this->status_verifikasi) {
            'disetujui' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'ditolak'   => 'bg-rose-50 text-rose-800 border-rose-200',
            default     => 'bg-amber-50 text-amber-800 border-amber-200',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanLaporan extends Model
{
    protected $table = 'penugasan_laporans';

    public const STATUS_LIST = [
        'menunggu',
        'diterima',
        'ditolak',
        'ditangani',
        'menunggu_verifikasi',
        'selesai',
    ];

    protected $fillable = [
        'laporan_id',
        'instansi_id',
        'diteruskan_oleh',
        'status',
        'diterima_at',
        'selesai_at',
        'batas_respons_at',
        'catatan_instansi',
        'alasan_tolak',
    ];

    protected $casts = [
        'diterima_at'      => 'datetime',
        'selesai_at'       => 'datetime',
        'batas_respons_at' => 'datetime',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function instansi()
    {
        return $this->belongsTo(Instansi::class);
    }

    public function diteruskanOleh()
    {
        return $this->belongsTo(User::class, 'diteruskan_oleh');
    }

    public function buktiPenanganans()
    {
        return $this->hasMany(BuktiPenanganan::class, 'penugasan_id');
    }

    public const BATAS_PENOLAKAN = 3;

    public static function jumlahInstansiMenolak(int $laporanId): int
    {
        return static::where('laporan_id', $laporanId)
            ->where('status', 'ditolak')
            ->distinct()
            ->count('instansi_id');
    }

    public function bolehDitolak(): bool
    {
        return self::jumlahInstansiMenolak($this->laporan_id) < self::BATAS_PENOLAKAN;
    }

    public function isLewatBatas(): bool
    {
        return $this->status === 'menunggu' && $this->batas_respons_at && now()->greaterThan($this->batas_respons_at);
    }

    public function sisaWaktuRespons(): ?string
    {
        if (!$this->batas_respons_at || $this->status !== 'menunggu') {
            return null;
        }

        if ($this->isLewatBatas()) {
            return 'Terlambat ' . $this->batas_respons_at->diffForHumans(null, true);
        }

        return $this->batas_respons_at->diffForHumans(null, true) . ' lagi';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu'            => 'Menunggu Respons',
            'diterima'            => 'Diterima Instansi',
            'ditolak'             => 'Ditolak Instansi',
            'ditangani'           => 'Sedang Ditangani',
            'menunggu_verifikasi' => 'Menunggu Verifikasi Admin',
            'selesai'             => 'Selesai',
            default               => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function badgeClasses(): string
    {
        return match ($this->status) {
            'menunggu'            => 'bg-amber-50 text-amber-800 border-amber-200 ring-1 ring-amber-500/10',
            'diterima'            => 'bg-sky-50 text-sky-800 border-sky-200 ring-1 ring-sky-500/10',
            'ditolak'             => 'bg-rose-50 text-rose-800 border-rose-200 ring-1 ring-rose-500/10',
            'ditangani'           => 'bg-indigo-50 text-indigo-800 border-indigo-200 ring-1 ring-indigo-500/10',
            'menunggu_verifikasi' => 'bg-purple-50 text-purple-800 border-purple-200 ring-1 ring-purple-500/10',
            'selesai'             => 'bg-emerald-50 text-emerald-800 border-emerald-200 ring-1 ring-emerald-500/10',
            default               => 'bg-stone-100 text-stone-700 border-stone-200',
        };
    }
}

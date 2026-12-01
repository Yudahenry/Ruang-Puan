<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instansi extends Model
{
    protected $table = 'instansis';

    protected $fillable = [
        'user_id',
        'nama',
        'jenis',
        'alamat',
        'no_telepon',
        'email_kontak',
        'jam_layanan',
        'nama_pic',
        'status_verifikasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wilayahs()
    {
        return $this->hasMany(InstansiWilayah::class);
    }

    public function wilayahCakupan()
    {
        return $this->hasMany(InstansiWilayah::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenisLabel();
    }

    public function penugasans()
    {
        return $this->hasMany(PenugasanLaporan::class);
    }

    public function isAktif(): bool
    {
        return $this->status_verifikasi === 'aktif' && ($this->user?->status === 'aktif');
    }

    public function jenisLabel(): string
    {
        return match ($this->jenis) {
            'unit_ppa'    => 'Unit PPA (Kepolisian)',
            'uptd_ppa'    => 'UPTD PPA',
            'dinas_pppa'  => 'Dinas PPPA',
            'lbh'         => 'Lembaga Bantuan Hukum (LBH)',
            'rumah_sakit' => 'Rumah Sakit / Faskes Terpadu',
            'lainnya'     => 'Instansi Lainnya',
            default       => ucfirst(str_replace('_', ' ', (string) $this->jenis)),
        };
    }

    public function cakupanWilayahRingkasan(): string
    {
        $wilayahs = $this->wilayahs;
        if ($wilayahs->isEmpty()) {
            return 'Belum ditentukan';
        }

        $names = [];
        foreach ($wilayahs as $w) {
            $names[] = $w->nama_wilayah;
        }

        return implode(', ', array_slice($names, 0, 3)) . (count($names) > 3 ? ' +' . (count($names) - 3) . ' lainnya' : '');
    }
}

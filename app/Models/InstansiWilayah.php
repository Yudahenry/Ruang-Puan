<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstansiWilayah extends Model
{
    protected $table = 'instansi_wilayah';

    protected $fillable = [
        'instansi_id',
        'level',
        'wilayah_kode',
    ];

    public function instansi()
    {
        return $this->belongsTo(Instansi::class);
    }

    public function getNamaWilayahAttribute(): string
    {
        if ($this->level === 'kecamatan') {
            $kec = WilayahKecamatan::with('kota')->find($this->wilayah_kode);
            if ($kec) {
                return 'Kec. ' . $kec->nama . ($kec->kota ? ' (' . $kec->kota->nama . ')' : '');
            }
        } else {
            $kota = WilayahKota::find($this->wilayah_kode);
            if ($kota) {
                return $kota->nama;
            }
        }

        return $this->wilayah_kode;
    }
}

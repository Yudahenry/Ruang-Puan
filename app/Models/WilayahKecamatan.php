<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahKecamatan extends Model
{
    protected $table = 'wilayah_kecamatans';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'kota_kode',
        'nama',
    ];

    public function kota()
    {
        return $this->belongsTo(WilayahKota::class, 'kota_kode', 'kode');
    }
}

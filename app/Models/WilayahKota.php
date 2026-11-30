<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahKota extends Model
{
    protected $table = 'wilayah_kotas';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'provinsi_kode',
        'nama',
    ];

    public function provinsi()
    {
        return $this->belongsTo(WilayahProvinsi::class, 'provinsi_kode', 'kode');
    }

    public function kecamatans()
    {
        return $this->hasMany(WilayahKecamatan::class, 'kota_kode', 'kode');
    }
}

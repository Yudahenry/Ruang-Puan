<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahProvinsi extends Model
{
    protected $table = 'wilayah_provinsis';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function kotas()
    {
        return $this->hasMany(WilayahKota::class, 'provinsi_kode', 'kode');
    }
}

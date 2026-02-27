<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $table = 'motor';

    protected $fillable = [
        'nama_motor',
        'id_jenis',
        'harga_jual',
        'deskripsi_motor',
        'warna',
        'kapasitas_mesin',
        'tahun_produksi',
        'foto1',
        'foto2',
        'foto3',
        'stok',
    ];

    public function jenis()
    {
        return $this->belongsTo(JenisMotor::class, 'id_jenis');
    }

    public function pengajuanKredits()
    {
        return $this->hasMany(PengajuanKredit::class, 'id_motor');
    }
}
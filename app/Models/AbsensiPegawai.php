<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiPegawai extends Model
{
    protected $table = 'absensi_pegawai';
    public $timestamps = false;
    protected $guarded = [];
    
    public function pegawaiMaster()
    {
        return $this->belongsTo(Pegawai::class, 'nama_petugas', 'nama');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananKtp extends Model
{
    // Arahkan ke tabel MySQL yang tepat
    protected $table = 'layanan_ktp';
    
    // Matikan timestamps bawaan Laravel karena kita pakai waktu_input native MySQL
    public $timestamps = false;

    // Buka semua kolom agar bisa diisi oleh Controller
    protected $guarded = [];

    protected $fillable = ['nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'username', 'keterangan_ganti', 'penanggung_jawab', 'tanggal_input', 'status'];
}
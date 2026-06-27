<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\LayananKtp;
use App\Models\LayananKk;
use App\Models\AktaNikah;
use App\Models\PendataanAnak;
use App\Models\PerubahanNama;
use App\Models\AbsensiPegawai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Tentukan Rentang Waktu Minggu Ini
        $senin_minggu_ini = date('Y-m-d', strtotime('monday this week'));
        $minggu_ini = date('Y-m-d', strtotime('sunday this week'));

        // 2. Data Kartu Top
        $total_pegawai = Pegawai::where('status', 'Aktif')->count();
        $total_ktp = LayananKtp::count();
        $total_kk = LayananKk::count();
        $total_nikah = AktaNikah::count();

        // 3. Logika Top 3 Pegawai Terbaik (Berdasarkan Jam Kerja Sepanjang Masa)
        $top_3_pegawai = AbsensiPegawai::select('nama_petugas', DB::raw('SUM(durasi) as total_jam'))
            ->whereHas('pegawaiMaster', function($q) {
                $q->where('status', 'Aktif'); // Hanya hitung pegawai yang belum dipecat
            })
            ->groupBy('nama_petugas')
            ->orderBy('total_jam', 'DESC')
            ->limit(3)
            ->get();

        // 3B. Logika Top 3 Staff Layanan KTP (Penanggung Jawab Terbanyak)
        $top_3_ktp = LayananKtp::select('penanggung_jawab', DB::raw('COUNT(id) as total_ktp'))
            ->groupBy('penanggung_jawab')
            ->orderBy('total_ktp', 'DESC')
            ->limit(3)
            ->get();

        // 4. Persiapan Data Grafik (Chart.js) - 7 Hari Terakhir
        $label_hari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sat', 'Min'];
        $data_absensi_harian = [];
        $data_layanan_harian = [];

        for ($i = 0; $i < 7; $i++) {
            $tgl_target = date('Y-m-d', strtotime($senin_minggu_ini . " +$i days"));
            
            // Hitung Absensi Harian
            $data_absensi_harian[] = AbsensiPegawai::where('tanggal', $tgl_target)->count();
            
            // Hitung Layanan Harian (Gabungan KTP, KK, Nikah, Anak, Nama)
            $layanan_harian = LayananKtp::where('tanggal_input', $tgl_target)->count() +
                              LayananKk::where('tanggal_input', $tgl_target)->count() +
                              AktaNikah::where('tanggal_pengajuan', $tgl_target)->count() +
                              PendataanAnak::where('tanggal_input', $tgl_target)->count() +
                              PerubahanNama::where('tanggal_pengajuan', $tgl_target)->count();
            
            $data_layanan_harian[] = $layanan_harian;
        }

        // 5. Data Chart Top 7 Pegawai
        $top_7_pegawai = AbsensiPegawai::select('nama_petugas', DB::raw('SUM(durasi) as total_jam'))
            ->whereHas('pegawaiMaster', function($q) {
                $q->where('status', 'Aktif');
            })
            ->groupBy('nama_petugas')
            ->orderBy('total_jam', 'DESC')
            ->limit(7)
            ->get();

        $label_pegawai = $top_7_pegawai->pluck('nama_petugas')->toArray();
        $data_jam_pegawai = $top_7_pegawai->pluck('total_jam')->toArray();

        return view('dashboard.index', compact(
            'total_pegawai', 
            'total_ktp', 
            'total_kk', 
            'total_nikah', 
            'top_3_pegawai',
            'top_3_ktp',
            'label_hari',
            'data_absensi_harian',
            'data_layanan_harian',
            'label_pegawai',
            'data_jam_pegawai'
        ));
    }
}
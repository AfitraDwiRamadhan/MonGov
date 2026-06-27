<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbsensiPegawai;
use App\Models\LayananKtp;
use App\Models\LayananKk;
use App\Models\PerubahanNama;
use App\Models\PendataanAnak;
use App\Models\PartaiPolitik;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function index()
    {
        return view('export.index');
    }

    public function process(Request $request)
    {
        if (auth()->user()->role === 'Viewer') {
            return redirect()->back()->with('error', 'Akses ditolak! Viewer tidak diizinkan mengunduh data.');
        }

        $kategori = $request->kategori_export;
        $tgl_mulai = $request->tanggal_mulai;
        $tgl_selesai = $request->tanggal_selesai;
        
        $fileName = 'rekap_montara_' . $kategori . '_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($kategori, $tgl_mulai, $tgl_selesai) {
            $file = fopen('php://output', 'w');
            
            // INJEKSI UTF-8 BOM AGAR EXCEL MEMBACA KOLOM DENGAN SEMPURNA & TIDAK BERANTAKAN
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($kategori == 'absensi' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA ABSENSI PEGAWAI ---']);
                fputcsv($file, ['No', 'Nama Petugas', 'Nama Warga', 'Jenis Layanan', 'Jam Masuk', 'Jam Keluar', 'Durasi (Jam)', 'Tarif', 'Total Gaji', 'Tanggal Input']);
                
                $data = AbsensiPegawai::whereBetween('tanggal', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama_petugas, $row->nama_warga, $row->jenis_layanan, 
                        $row->jam_masuk, $row->jam_keluar, $row->durasi, $row->biaya_masuk, 
                        $row->total_gaji, $row->tanggal
                    ]);
                }
                fputcsv($file, []); // Baris kosong pemisah
            }

            if ($kategori == 'ktp' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA LAYANAN KTP ---']);
                fputcsv($file, ['No', 'Nama Lengkap', 'Tempat Lahir', 'Tanggal Lahir', 'Keterangan Ganti', 'Penanggung Jawab', 'Tanggal Input']);
                
                $data = LayananKtp::whereBetween('tanggal_input', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama_lengkap, $row->tempat_lahir, $row->tanggal_lahir, 
                        $row->keterangan_ganti, $row->penanggung_jawab, $row->tanggal_input
                    ]);
                }
                fputcsv($file, []);
            }

            if ($kategori == 'kk' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA LAYANAN KARTU KELUARGA ---']);
                fputcsv($file, ['No', 'Kepala Keluarga', 'Alamat Tinggal', 'Daftar Anggota', 'Penanggung Jawab', 'Tanggal Input']);
                
                $data = LayananKk::whereBetween('tanggal_input', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    // Membersihkan enter/newline di daftar anggota agar tidak merusak baris Excel
                    $anggota_bersih = str_replace(array("\r", "\n"), ' | ', $row->daftar_anggota_keluarga);
                    fputcsv($file, [
                        $no++, $row->nama_kepala_keluarga, $row->alamat_tinggal, 
                        $anggota_bersih, $row->penanggung_jawab, $row->tanggal_input
                    ]);
                }
                fputcsv($file, []);
            }

            if ($kategori == 'nama' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA PERUBAHAN NAMA ---']);
                fputcsv($file, ['No', 'Nama Lama', 'Nama Baru', 'Alasan', 'Penanggung Jawab', 'Tanggal Pengajuan']);
                
                $data = PerubahanNama::whereBetween('tanggal_pengajuan', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama_lama, $row->nama_baru, $row->alasan_perubahan, 
                        $row->penanggung_jawab, $row->tanggal_pengajuan
                    ]);
                }
                fputcsv($file, []);
            }

            if ($kategori == 'anak' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA PENDATAAN ANAK ---']);
                fputcsv($file, ['No', 'Nama Anak', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Nama Orang Tua', 'Alamat', 'Petugas']);
                
                $data = PendataanAnak::whereBetween('tanggal_input', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama_anak, $row->tempat_lahir, $row->tanggal_lahir, 
                        $row->jenis_kelamin, $row->nama_orang_tua, $row->alamat, $row->petugas_pendata
                    ]);
                }
                fputcsv($file, []);
            }

            if ($kategori == 'partai' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA PARTAI POLITIK ---']);
                fputcsv($file, ['No', 'Nama Partai', 'Ketua Umum', 'Jumlah Anggota', 'Alamat Sekretariat', 'Penanggung Jawab']);
                
                $data = PartaiPolitik::whereBetween('tanggal_input', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama_partai, $row->nama_ketua, $row->jumlah_anggota, 
                        $row->alamat_sekretariat, $row->penanggung_jawab
                    ]);
                }
            }
            if ($kategori == 'pegawai' || $kategori == 'semua') {
                fputcsv($file, ['--- DATA PEGAWAI ---']);
                fputcsv($file, ['No', 'Nama', 'Jabatan', 'Status', 'Tanggal Input']);
                
                $data = \App\Models\Pegawai::whereBetween('created_at', [$tgl_mulai, $tgl_selesai])->get();
                $no = 1;
                foreach ($data as $row) {
                    fputcsv($file, [
                        $no++, $row->nama, $row->jabatan, $row->status, 
                        date('Y-m-d', strtotime($row->created_at))
                    ]);
                }
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
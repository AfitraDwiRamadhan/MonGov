<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbsensiPegawai;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class AbsensiPegawaiController extends Controller
{
    private function dapatkanTarifPangkat($jabatan) {
        switch ($jabatan) {
            case 'Head':
            case 'Deputy': return 200.0;
            case 'Sekretaris':
            case 'Kepala divisi': return 150.0;
            default: return 100.0;
        }
    }

    private function hitungKalkulasi($jabatan, $jam_masuk, $jam_keluar) {
        $biaya_per_jam = $this->dapatkanTarifPangkat($jabatan);
        
        // Membersihkan huruf dan menyisakan angka serta titik dua
        $jm = preg_replace('/[^\d:]/', '', $jam_masuk);
        $jk = preg_replace('/[^\d:]/', '', $jam_keluar);
        
        if (strlen($jm) <= 5 && !empty($jm)) $jm .= ':00';
        if (strlen($jk) <= 5 && !empty($jk)) $jk .= ':00';
        
        $waktu_masuk = strtotime($jm);
        $waktu_keluar = strtotime($jk);
        $durasi = 0;
        
        if ($waktu_masuk !== false && $waktu_keluar !== false) {
            if ($waktu_keluar < $waktu_masuk) $waktu_keluar += 86400; 
            $durasi = max(0, round(($waktu_keluar - $waktu_masuk) / 3600, 2));
        }
        
        return [
            'biaya_per_jam' => $biaya_per_jam,
            'jam_masuk' => $jm,
            'jam_keluar' => $jk,
            'durasi' => $durasi,
            'total_gaji' => $biaya_per_jam * $durasi
        ];
    }

    public function index(Request $request)
    {
        $query = AbsensiPegawai::orderBy('id', 'desc');

        // FITUR FILTER PERIODE GLOBAL TETAP AMAN
        if ($request->filled('filter_periode')) {
            $query->where('tanggal', $request->filter_periode);
        }

        $absensi = $query->get();

        $list_periode = AbsensiPegawai::select('tanggal')
                        ->whereNotNull('tanggal')
                        ->where('tanggal', '!=', '')
                        ->distinct()
                        ->orderBy('tanggal', 'desc')
                        ->pluck('tanggal');

        return view('absensi.index', compact('absensi', 'list_periode'));
    }

    public function storeManual(Request $request)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $request->validate([
            'nama_petugas' => 'required',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'tanggal' => 'required'
        ]);

        $pegawai = Pegawai::where('nama', $request->nama_petugas)->where('status', 'Aktif')->first();
        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pegawai tidak terdaftar atau status sudah tidak aktif.');
        }

        $calc = $this->hitungKalkulasi($pegawai->jabatan, $request->jam_masuk, $request->jam_keluar);

        $existing_absen = AbsensiPegawai::where('nama_petugas', $pegawai->nama)
                                        ->where('tanggal', $request->tanggal)
                                        ->first();

        if ($existing_absen) {
            $existing_absen->update([
                'durasi' => $existing_absen->durasi + $calc['durasi'],
                'total_gaji' => $existing_absen->total_gaji + $calc['total_gaji']
            ]);
            return redirect()->back()->with('success', 'Data ditambahkan! Durasi & Gaji telah diakumulasi ke rekor tersebut.');
        }

        AbsensiPegawai::create([
            'nama_petugas' => $pegawai->nama,
            'nama_warga' => $request->input('nama_warga', '-'),
            'jenis_layanan' => $request->input('jenis_layanan', '-'),
            'biaya_masuk' => $calc['biaya_per_jam'],
            'jam_masuk' => $calc['jam_masuk'],
            'jam_keluar' => $calc['jam_keluar'],
            'durasi' => $calc['durasi'],
            'total_gaji' => $calc['total_gaji'],
            'tanggal' => $request->tanggal,
            'petugas_input' => auth()->user()->nama_lengkap
        ]);

        return redirect()->back()->with('success', 'Absensi manual berhasil terekam.');
    }

    public function storeBulk(Request $request)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $raw_data = $request->input('bulk_data');
        $raw_data = str_replace(["\xC2\xA0", "\r", "\xE2\x80\x8B", "\xEF\xBB\xBF"], [' ', '', '', ''], $raw_data);
        
        // MENGGUNAKAN TANGGAL GLOBAL MURNI SEBAGAI STRING PERIODE (Format Filter Mingguan)
        $tanggal_global = $request->input('tanggal_global', 'Periode Tanpa Tanggal');
        
        $lines = explode("\n", $raw_data);
        $records = [];
        $current_record = [];
        
        foreach ($lines as $line) {
            $line = trim($line, " \t\n\r\0\x0B");
            if (empty($line)) continue;
            
            // 1. Cek Ganti Nama (Buka Rekor Baru)
            if (preg_match('/Nama.*:\s*(.*)/i', $line, $m)) {
                if (!empty($current_record)) {
                    // Pastikan record sebelumnya ada jam masuknya
                    if (isset($current_record['jam_masuk']) && $current_record['jam_masuk'] !== '00:00:00') {
                        $records[] = $current_record;
                    }
                }
                
                $nama_bersih = preg_replace('/[^\p{L}\p{N}\s\.\-\'\,]/u', '', trim($m[1]));
                $nama_bersih = rtrim(trim($nama_bersih), '.'); // Penghancur Titik di Akhir Nama

                $current_record = [
                    'nama_petugas' => trim($nama_bersih),
                    'nama_warga' => '-',
                    'jenis_layanan' => '-',
                    'jam_masuk' => '00:00:00',
                    'jam_keluar' => '00:00:00'
                ];
            } 
            // 2. Cek Keterangan
            elseif (preg_match('/(?:Keterangan|Aktivitas|Kegiatan).*:\s*(.*)/i', $line, $m)) {
                if (isset($current_record['jenis_layanan'])) {
                    $ket_bersih = preg_replace('/[^\p{L}\p{N}\s\.\-\'\,]/u', '', trim($m[1]));
                    $current_record['jenis_layanan'] = trim($ket_bersih);
                }
            } 
            // 3. RADAR WAKTU SHIFT GOD MODE (Multi-Shift, spasi berantakan, Wita/Wib)
            elseif (preg_match('/(\d{1,2}\s*[:\.\-]\s*\d{2})\s*(?:[A-Za-z]+\s*)?(?:-|s\/d|sd|sampai|to)\s*(\d{1,2}\s*[:\.\-]\s*\d{2})/i', $line, $m)) {
                if (isset($current_record['jam_masuk'])) {
                    
                    // MULTI-SHIFT CLONING: Jika shift pertama sudah ada isinya, buat record bayangan untuk shift kedua
                    if ($current_record['jam_masuk'] !== '00:00:00') {
                        $records[] = $current_record;
                        $current_record = [
                            'nama_petugas' => $current_record['nama_petugas'],
                            'nama_warga' => $current_record['nama_warga'],
                            'jenis_layanan' => $current_record['jenis_layanan'],
                            'jam_masuk' => '00:00:00',
                            'jam_keluar' => '00:00:00'
                        ];
                    }

                    // Merapikan angka jam
                    $raw_masuk = str_replace(['.', '-', ' '], [':', ':', ''], trim($m[1]));
                    $raw_keluar = str_replace(['.', '-', ' '], [':', ':', ''], trim($m[2]));
                    
                    $current_record['jam_masuk'] = preg_replace('/[^\d:]/', '', $raw_masuk);
                    $current_record['jam_keluar'] = preg_replace('/[^\d:]/', '', $raw_keluar);
                }
            }
        }
        
        if (!empty($current_record) && $current_record['jam_masuk'] !== '00:00:00') {
            $records[] = $current_record;
        }

        if (empty($records)) {
            return redirect()->back()->with('error', 'Sistem gagal mengekstrak data! Pastikan format sesuai.');
        }
        
        $berhasil = 0;
        $diakumulasi = 0;
        $lewat = 0;
        
        DB::beginTransaction();
        try {
            foreach ($records as $rec) {
                $nama_bersih = trim($rec['nama_petugas']);
                
                // Cari Pegawai
                $pegawai = Pegawai::where('nama', 'LIKE', '%' . $nama_bersih . '%')->where('status', 'Aktif')->first();
                if (!$pegawai) {
                    $pegawai = Pegawai::where(DB::raw('TRIM(nama)'), $nama_bersih)->where('status', 'Aktif')->first();
                }

                if (!$pegawai) {
                    $lewat++;
                    continue; 
                }
                
                $calc = $this->hitungKalkulasi($pegawai->jabatan, $rec['jam_masuk'], $rec['jam_keluar']);

                // SISTEM AKUMULASI BERDASARKAN TANGGAL GLOBAL (Contoh: "14 Juni 2026 - 20 Juni 2026")
                $existing_absen = AbsensiPegawai::where('nama_petugas', $pegawai->nama)
                                                ->where('tanggal', $tanggal_global)
                                                ->first();

                if ($existing_absen) {
                    // NAMA SUDAH ADA DI MINGGU INI -> TOTALKAN DURASI DAN GAJINYA!
                    $existing_absen->update([
                        'durasi' => $existing_absen->durasi + $calc['durasi'],
                        'total_gaji' => $existing_absen->total_gaji + $calc['total_gaji']
                    ]);
                    $diakumulasi++;
                } else {
                    // NAMA BELUM ADA DI MINGGU INI -> BUAT BARIS BARU!
                    AbsensiPegawai::create([
                        'nama_petugas' => $pegawai->nama,
                        'nama_warga' => $rec['nama_warga'],
                        'jenis_layanan' => $rec['jenis_layanan'],
                        'biaya_masuk' => $calc['biaya_per_jam'],
                        'jam_masuk' => $calc['jam_masuk'],
                        'jam_keluar' => $calc['jam_keluar'],
                        'durasi' => $calc['durasi'],
                        'total_gaji' => $calc['total_gaji'],
                        'tanggal' => $tanggal_global, // Masukkan murni sebagai string "21 Juni - 27 Juni"
                        'petugas_input' => auth()->user()->nama_lengkap ?? 'System'
                    ]);
                    $berhasil++;
                }
            }
            DB::commit();

            $pesan = "Smart Parser Selesai! ";
            if ($berhasil > 0) $pesan .= "$berhasil Baris Pegawai Baru Dibuat. ";
            if ($diakumulasi > 0) $pesan .= "$diakumulasi Shift Harian berhasil dijumlahkan (Diakumulasi). ";
            if ($lewat > 0) $pesan .= "($lewat ditolak karena nama tidak terdaftar/tidak aktif).";

            return redirect()->back()->with('success', $pesan);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses Bulk Absensi. Detail: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        
        $absen = AbsensiPegawai::findOrFail($id);
        $pegawai = Pegawai::where('nama', $absen->nama_petugas)->first();
        
        $calc = $this->hitungKalkulasi(
            $pegawai->jabatan ?? 'Staf', 
            $request->jam_masuk, 
            $request->jam_keluar
        );

        $absen->update([
            'nama_warga' => $request->nama_warga,
            'jenis_layanan' => $request->jenis_layanan,
            'jam_masuk' => $calc['jam_masuk'],
            'jam_keluar' => $calc['jam_keluar'],
            'durasi' => $calc['durasi'],
            'total_gaji' => $calc['total_gaji'],
            'tanggal' => $request->tanggal
        ]);

        return redirect()->back()->with('success', 'Data absensi & gaji berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        AbsensiPegawai::destroy($id);
        return redirect()->back()->with('success', 'Data absensi dihapus.');
    }
}
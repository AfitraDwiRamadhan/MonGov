<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananKtp;
use Illuminate\Support\Facades\DB;

class LayananKtpController extends Controller
{
    public function index()
    {
        $ktp_data = LayananKtp::orderBy('id', 'desc')->get();
        return view('ktp.index', compact('ktp_data'));
    }

    public function storeManual(Request $request)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $request->validate([
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'username' => 'required',
            'keterangan_ganti' => 'required',
            'status' => 'required'
        ]);

        LayananKtp::create([
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir ?? date('Y-m-d'),
            'username' => $request->username,
            'keterangan_ganti' => $request->keterangan_ganti,
            'penanggung_jawab' => auth()->user()->nama_lengkap ?? 'System',
            'tanggal_input' => date('Y-m-d'),
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Data KTP manual berhasil ditambahkan.');
    }

    public function storeBulk(Request $request)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $raw_data = $request->input('bulk_data');
        $raw_data = str_replace(["\xC2\xA0", "\r"], [' ', ''], $raw_data);
        
        $lines = explode("\n", $raw_data);
        $records = [];
        $current_record = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // REGEX FIX 1: Tangkap "Nama IC :" atau "Nama Lengkap :"
            if (preg_match('/Nama\s*(?:Lengkap|IC)?\s*:\s*(.*)/i', $line, $m)) {
                if (!empty($current_record)) {
                    $records[] = $current_record;
                }
                $current_record = [
                    'nama_lengkap' => trim($m[1]),
                    'tempat_lahir' => '-',
                    'tanggal_lahir' => date('Y-m-d'),
                    'username' => '-',
                    'keterangan_ganti' => 'Baru',
                    'status' => 'Selesai' // Default langsung selesai
                ];
            }
            // REGEX FIX 2: Tangkap "Penerima (username) :", "Username :", "Discord :"
            elseif (preg_match('/(?:Username|Discord|Roblox|Penerima.*)\s*:\s*(.*)/i', $line, $m)) {
                if (isset($current_record['username'])) {
                    $current_record['username'] = trim($m[1]);
                }
            }
            // REGEX FIX 3: Tangkap "Tempat, Tanggal Lahir :" atau "TTL :"
            elseif (preg_match('/(?:TTL|Tempat(?:,\s*Tanggal)?\s*Lahir)\s*:\s*(.*)/i', $line, $m)) {
                if (isset($current_record['tempat_lahir'])) {
                    // Karena staf menggabung Tempat & Tanggal (contoh: Sevilla, 08 November 2004)
                    // Kita simpan utuh ke kolom tempat_lahir agar tidak ada data yang hilang
                    $current_record['tempat_lahir'] = trim($m[1]);
                }
            }
            // REGEX FIX 4: Jika ada kolom "Keterangan" atau "Jenis Pengajuan"
            elseif (preg_match('/(?:Jenis|Keterangan|Pengajuan)\s*:\s*(.*)/i', $line, $m)) {
                if (isset($current_record['keterangan_ganti'])) {
                    $current_record['keterangan_ganti'] = trim($m[1]);
                }
            }
        }

        if (!empty($current_record)) {
            $records[] = $current_record;
        }

        if (empty($records)) {
            return redirect()->back()->with('error', 'Sistem gagal mengekstrak data! Pastikan Anda mem-paste format yang memiliki label "Nama IC :"');
        }

        $berhasil = 0;
        
        DB::beginTransaction();
        try {
            foreach ($records as $rec) {
                LayananKtp::create([
                    'nama_lengkap' => $rec['nama_lengkap'],
                    'tempat_lahir' => $rec['tempat_lahir'],
                    'tanggal_lahir' => $rec['tanggal_lahir'],
                    'username' => $rec['username'],
                    'keterangan_ganti' => $rec['keterangan_ganti'],
                    'penanggung_jawab' => auth()->user()->nama_lengkap ?? 'System',
                    'tanggal_input' => date('Y-m-d'),
                    'status' => $rec['status']
                ]);
                $berhasil++;
            }
            DB::commit();
            return redirect()->back()->with('success', "Smart Parser sukses membaca format baru! $berhasil KTP berhasil masuk database.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses injeksi data. Detail: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $request->validate([
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'username' => 'required',
            'keterangan_ganti' => 'required',
            'status' => 'required'
        ]);

        $ktp = LayananKtp::findOrFail($id);
        
        $ktp->update([
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'username' => $request->username,
            'keterangan_ganti' => $request->keterangan_ganti,
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Data log KTP berhasil diperbarui secara permanen.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        LayananKtp::destroy($id);
        return redirect()->back()->with('success', 'Data log KTP berhasil dihapus dari sistem.');
    }
}
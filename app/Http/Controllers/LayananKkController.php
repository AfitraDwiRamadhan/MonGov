<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananKk;
use Illuminate\Support\Facades\DB;

class LayananKkController extends Controller
{
    public function index()
    {
        $kk_data = LayananKk::orderBy('id', 'desc')->get();
        return view('kk.index', compact('kk_data'));
    }

    public function storeBulk(Request $request)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');

        $raw_data = $request->input('bulk_data');
        $raw_data = str_replace(["\xC2\xA0", "\r"], [' ', ''], $raw_data);
        
        $blocks = preg_split('/\n\s*\n/', $raw_data);
        $berhasil = 0;
        
        DB::beginTransaction();
        try {
            foreach ($blocks as $block) {
                if (trim($block) == '') continue;
                
                $kk = [
                    'nama_kepala_keluarga' => '-',
                    'alamat_tinggal' => '-',
                    'daftar_anggota_keluarga' => '-',
                    'username' => '-',
                    'penanggung_jawab' => auth()->user()->nama_lengkap,
                    'lampiran_surat_nikah' => '-',
                    'lampiran_foto_ktp' => '-',
                    'tanggal_input' => date('Y-m-d')
                ];

                if (preg_match('/Nama Lengkap Kepala Keluarga\s*:\s*(.*)/i', $block, $m)) $kk['nama_kepala_keluarga'] = trim($m[1]);
                if (preg_match('/Alamat Tinggal Keluarga\s*:\s*(.*)/i', $block, $m)) $kk['alamat_tinggal'] = trim($m[1]);
                if (preg_match('/Daftar Nama Anggota Keluarga\s*:\s*(.*?)(?=\nUsername|\nPenanggung Jawab|$)/is', $block, $m)) {
                    $kk['daftar_anggota_keluarga'] = trim($m[1]);
                }
                if (preg_match('/Username\s*:\s*(.*)/i', $block, $m)) $kk['username'] = trim($m[1]);
                if (preg_match('/Penanggung Jawab\s*:\s*(.*)/i', $block, $m)) $kk['penanggung_jawab'] = trim($m[1]);
                if (preg_match('/Lampiran Surat Nikah\s*:\s*(.*)/i', $block, $m)) $kk['lampiran_surat_nikah'] = trim($m[1]);
                if (preg_match('/Lampiran Foto Ktp\s*:\s*(.*)/i', $block, $m)) $kk['lampiran_foto_ktp'] = trim($m[1]);

                LayananKk::create($kk);
                $berhasil++;
            }
            DB::commit();
            return redirect()->back()->with('success', "$berhasil Data Kartu Keluarga berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat menyimpan data KK.');
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        $kk = LayananKk::findOrFail($id);
        $kk->update($request->all());
        return redirect()->back()->with('success', 'Data KK diperbarui.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        LayananKk::destroy($id);
        return redirect()->back()->with('success', 'Data KK dihapus.');
    }
}
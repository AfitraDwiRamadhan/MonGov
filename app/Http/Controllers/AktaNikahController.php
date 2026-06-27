<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AktaNikah;
use Illuminate\Support\Facades\DB;

class AktaNikahController extends Controller
{
    public function index()
    {
        $nikah_data = AktaNikah::orderBy('id', 'desc')->get();
        return view('nikah.index', compact('nikah_data'));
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
                
                $nikah = [
                    'nama_perempuan' => '-',
                    'username_roblox_perempuan' => '-',
                    'username_discord_perempuan' => '-',
                    'nama_laki_laki' => '-',
                    'username_roblox_laki_laki' => '-',
                    'username_discord_laki_laki' => '-',
                    'tanggal_pengajuan' => date('Y-m-d'),
                    'staff_lapangan' => auth()->user()->nama_lengkap,
                    'lampiran_foto_latar_biru' => '-'
                ];

                $lines = explode("\n", $block);
                $is_laki = false;
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (preg_match('/Nama IC Perempuan\s*:\s*(.*)/i', $line, $m)) $nikah['nama_perempuan'] = trim($m[1]);
                    if (preg_match('/Nama IC Laki-Laki\s*:\s*(.*)/i', $line, $m)) {
                        $nikah['nama_laki_laki'] = trim($m[1]);
                        $is_laki = true;
                    }
                    if (preg_match('/Username\s*\(Rblx\)\s*:\s*(.*)/i', $line, $m)) {
                        if ($is_laki) $nikah['username_roblox_laki_laki'] = trim($m[1]);
                        else $nikah['username_roblox_perempuan'] = trim($m[1]);
                    }
                    if (preg_match('/Username\s*\(Discord\)\s*:\s*(.*)/i', $line, $m)) {
                        $discord = str_replace('`', '', trim($m[1]));
                        if ($is_laki) $nikah['username_discord_laki_laki'] = $discord;
                        else $nikah['username_discord_perempuan'] = $discord;
                    }
                    if (preg_match('/Tanggal Pengajuan\s*:\s*(.*)/i', $line, $m)) {
                        $parsed_date = strtotime(trim($m[1]));
                        if ($parsed_date) $nikah['tanggal_pengajuan'] = date('Y-m-d', $parsed_date);
                    }
                    if (preg_match('/Staff Lapangan\s*:\s*(.*)/i', $line, $m)) $nikah['staff_lapangan'] = trim($m[1]);
                    if (preg_match('/Foto Latar Biru Terlampir\s*:\s*(.*)/i', $line, $m)) $nikah['lampiran_foto_latar_biru'] = trim($m[1]);
                }

                AktaNikah::create($nikah);
                $berhasil++;
            }
            DB::commit();
            return redirect()->back()->with('success', "$berhasil Data Akta Nikah berhasil diterbitkan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pendaftaran pernikahan.');
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        $nikah = AktaNikah::findOrFail($id);
        $nikah->update($request->all());
        return redirect()->back()->with('success', 'Data pernikahan diupdate.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role === 'Viewer') return redirect()->back()->with('error', 'Akses ditolak!');
        AktaNikah::destroy($id);
        return redirect()->back()->with('success', 'Data pernikahan dihapus.');
    }
}
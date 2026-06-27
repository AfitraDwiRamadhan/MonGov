<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PerubahanNama;

class PerubahanNamaController extends Controller
{
    // FUNGSI INDEX YANG SEBELUMNYA TERLEWAT
    public function index()
    {
        $nama_log = PerubahanNama::orderBy('id', 'desc')->get();
        return view('perubahan-nama.index', compact('nama_log'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['penanggung_jawab'] = auth()->user()->nama_lengkap ?? 'System';
        $data['tanggal_pengajuan'] = date('Y-m-d');
        
        PerubahanNama::create($data);
        return redirect()->back()->with('success', 'Pengajuan perubahan nama tersimpan.');
    }

    public function update(Request $request, $id)
    {
        $perubahan = PerubahanNama::findOrFail($id);
        $perubahan->update($request->all());
        return redirect()->back()->with('success', 'Status perubahan nama diupdate.');
    }

    public function destroy($id)
    {
        PerubahanNama::destroy($id);
        return redirect()->back()->with('success', 'Pengajuan dihapus.');
    }
}
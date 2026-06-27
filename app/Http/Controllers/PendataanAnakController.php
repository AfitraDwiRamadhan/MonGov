<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendataanAnak;

class PendataanAnakController extends Controller
{
    // FUNGSI INDEX YANG SEBELUMNYA TERLEWAT
    public function index()
    {
        $anak = PendataanAnak::orderBy('id', 'desc')->get();
        return view('anak.index', compact('anak'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['petugas_pendata'] = auth()->user()->nama_lengkap ?? 'System';
        $data['tanggal_input'] = date('Y-m-d');
        
        PendataanAnak::create($data);
        return redirect()->back()->with('success', 'Data anak berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $anak = PendataanAnak::findOrFail($id);
        $anak->update($request->all());
        return redirect()->back()->with('success', 'Data anak berhasil direvisi.');
    }

    public function destroy($id)
    {
        PendataanAnak::destroy($id);
        return redirect()->back()->with('success', 'Data anak dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::orderBy('nama', 'asc')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function store(Request $request)
    {
        Pegawai::create($request->all());
        return redirect()->back()->with('success', 'Pegawai berhasil didaftarkan.');
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        // Mendukung perubahan status menjadi Demisioner / Dipecat
        $pegawai->update($request->all());
        return redirect()->back()->with('success', 'Data & Status Pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        // Hapus permanen. MySQL akan otomatis menghapus data Absensi berkat CASCADE.
        $pegawai->delete();
        return redirect()->back()->with('success', 'Pegawai dihapus permanen. Seluruh log absensi terkait telah di-reset.');
    }
}
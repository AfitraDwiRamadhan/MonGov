<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PartaiPolitik;

class PartaiPolitikController extends Controller
{
    // FUNGSI INDEX YANG SEBELUMNYA TERLEWAT
    public function index()
    {
        $partai = PartaiPolitik::orderBy('id', 'desc')->get();
        return view('partai.index', compact('partai'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['penanggung_jawab'] = auth()->user()->nama_lengkap ?? 'System';
        $data['tanggal_input'] = date('Y-m-d');
        
        PartaiPolitik::create($data);
        return redirect()->back()->with('success', 'Partai Politik baru terdaftar.');
    }

    public function update(Request $request, $id)
    {
        $partai = PartaiPolitik::findOrFail($id);
        $partai->update($request->all());
        return redirect()->back()->with('success', 'Informasi Partai Politik diperbarui.');
    }

    public function destroy($id)
    {
        PartaiPolitik::destroy($id);
        return redirect()->back()->with('success', 'Data Partai Politik dihapus.');
    }
}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow border-0 border-top border-4 border-success">
            <div class="card-header bg-white py-3 text-center">
                <h5 class="m-0 fw-bold text-success"><i class="fa-solid fa-file-excel me-2"></i>Export Data ke Excel (CSV Tereduksi)</h5>
                <p class="text-muted small m-0 mt-1">Unduh rekapitulasi data pemerintahan dengan susunan yang rapi</p>
            </div>
            <div class="card-body p-5">
                
                <form action="{{ route('export.process') }}" method="POST" target="_blank">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-2">Pilih Kategori Data yang Diexport:</label>
                        <select class="form-select form-select-lg border-success" name="kategori_export" required>
                            <option value="semua" selected>🌟 Semua Data (Gabungan)</option>
                            <option value="absensi">👨‍💼 Absensi Pegawai</option>
                            <option value="ktp">🪪 Layanan KTP</option>
                            <option value="kk">📄 Layanan Kartu Keluarga (KK)</option>
                            <option value="nama">✏️ Perubahan Nama KTP</option>
                            <option value="anak">👶 Pendataan Anak</option>
                            <option value="partai">🗳️ Partai Politik</option>
                            <option value="pegawai">👨‍💼 Pegawai</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Dari Tanggal:</label>
                            <input type="date" class="form-control" name="tanggal_mulai" value="{{ date('Y-m-01') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Sampai Tanggal:</label>
                            <input type="date" class="form-control" name="tanggal_selesai" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                        <i class="fa-solid fa-download me-2"></i> DOWNLOAD EXCEL RAPI
                    </button>

                </form>

            </div>
            <div class="card-footer bg-light text-center py-3">
                <small class="text-muted"><i class="fa-solid fa-circle-info me-1"></i> File akan terunduh dalam format <strong>.csv</strong> berstandar UTF-8 BOM yang dapat langsung dibuka rapi oleh Microsoft Excel.</small>
            </div>
        </div>
    </div>
</div>
@endsection
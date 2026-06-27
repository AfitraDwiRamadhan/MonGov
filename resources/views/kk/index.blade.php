@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-success"><i class="fa-solid fa-file-lines me-2"></i>Data Layanan Kartu Keluarga (KK)</h5>
        
        @if(Auth::user()->role !== 'Viewer')
        <div>
            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalBulkKk">
                <i class="fa-solid fa-paste me-1"></i> Smart Paste KK
            </button>
        </div>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kepala Keluarga</th>
                        <th>Alamat Tinggal</th>
                        <th style="width: 25%;">Daftar Anggota</th>
                        <th>Penanggung Jawab</th>
                        <th>Tgl Input</th>
                        <th>Status</th>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $kk_data = \App\Models\LayananKk::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($kk_data as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="align-middle">
                            <span class="fw-bold text-success">{{ $row->nama_kepala_keluarga }}</span><br>
                            <small class="text-muted"><i class="fa-brands fa-discord"></i> {{ $row->username }}</small>
                        </td>
                        <td class="align-middle">{{ $row->alamat_tinggal }}</td>
                        <td class="align-middle">
                            <div style="max-height: 80px; overflow-y: auto; font-size: 0.85rem;" class="text-muted">
                                {!! nl2br(e($row->daftar_anggota_keluarga)) !!}
                            </div>
                        </td>
                        <td class="align-middle">{{ $row->penanggung_jawab }}</td>
                        <td class="align-middle">{{ date('d/m/Y', strtotime($row->tanggal_input)) }}</td>
                        <td class="text-center align-middle">
                            @if($row->status == 'Pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($row->status == 'Proses')
                                <span class="badge bg-info text-white">Proses</span>
                            @elseif($row->status == 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-info btn-sm text-white mb-1" data-bs-toggle="modal" data-bs-target="#modalEditKk{{ $row->id }}" title="Edit Data">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('kk.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data KK ini secara permanen?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1" title="Hapus Data"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- MODAL EDIT KK -->
                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditKk{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Layanan Kartu Keluarga</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('kk.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Kepala Keluarga</label>
                                            <input type="text" class="form-control" name="nama_kepala_keluarga" value="{{ $row->nama_kepala_keluarga }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Username Discord</label>
                                            <input type="text" class="form-control" name="username" value="{{ $row->username }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Alamat Tinggal</label>
                                            <input type="text" class="form-control" name="alamat_tinggal" value="{{ $row->alamat_tinggal }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Daftar Anggota Keluarga</label>
                                            <textarea class="form-control" name="daftar_anggota_keluarga" rows="4" required>{{ $row->daftar_anggota_keluarga }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Status Pengajuan</label>
                                            <select class="form-select" name="status" required>
                                                <option value="Pending" {{ $row->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Proses" {{ $row->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                <option value="Selesai" {{ $row->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                <option value="Ditolak" {{ $row->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-info btn-sm text-white">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data layanan Kartu Keluarga.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL SMART PASTE KK -->
@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalBulkKk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-paste me-2"></i>Smart Block Parser KK (Format Baru)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('kk.storeBulk') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> Paste puluhan form KK sekaligus. Mesin akan otomatis mendeteksi batas antar formulir asalkan ada <strong>jeda baris kosong (Spasi Enter)</strong> di antara form 1 dan form 2.
                    </div>
                    <textarea class="form-control font-monospace" name="bulk_data" rows="15" required placeholder="Nama Lengkap Kepala Keluarga : &#10;Alamat Tinggal Keluarga :&#10;Daftar Nama Anggota Keluarga : &#10;..."></textarea>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold"><i class="fa-solid fa-microchip me-1"></i> Ekstrak & Simpan KK</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
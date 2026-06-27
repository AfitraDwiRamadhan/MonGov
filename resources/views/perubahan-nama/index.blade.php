@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-pen-to-square me-2"></i>Legalitas Perubahan Nama</h5>
        @if(Auth::user()->role !== 'Viewer')
        <button type="button" class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahNama">
            <i class="fa-solid fa-plus me-1"></i> Ajukan Perubahan
        </button>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="align-middle">Pemohon (Discord)</th>
                        <th class="align-middle">Nama Lama</th>
                        <th class="align-middle">Nama Baru</th>
                        <th class="align-middle">Alasan Perubahan</th>
                        <th class="align-middle">Tanggal Sakral</th>
                        <th class="align-middle">Penanggung Jawab</th>
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $nama_log = \App\Models\PerubahanNama::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($nama_log as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="align-middle"><code>@if(empty($row->username)) - @else {{ $row->username }} @endif</code></td>
                        <td class="text-danger text-decoration-line-through align-middle">{{ $row->nama_lama }}</td>
                        <td class="text-success fw-bold align-middle">{{ $row->nama_baru }}</td>
                        <td class="align-middle">{{ $row->alasan_perubahan }}</td>
                        <td class="align-middle">{{ date('d/m/Y', strtotime($row->tanggal_pengajuan)) }}</td>
                        <td class="align-middle">{{ $row->penanggung_jawab }}</td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-info btn-sm text-white mb-1" data-bs-toggle="modal" data-bs-target="#modalEditNama{{ $row->id }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('nama.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Batalkan legalitas perubahan nama ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- MODAL EDIT NAMA -->
                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditNama{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold">Edit Perubahan Nama</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('nama.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Username Discord</label>
                                            <input type="text" class="form-control" name="username" value="{{ $row->username }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Lama</label>
                                            <input type="text" class="form-control" name="nama_lama" value="{{ $row->nama_lama }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Baru</label>
                                            <input type="text" class="form-control" name="nama_baru" value="{{ $row->nama_baru }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Alasan</label>
                                            <textarea class="form-control" name="alasan_perubahan" rows="2" required>{{ $row->alasan_perubahan }}</textarea>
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada pengajuan perubahan nama resmi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH NAMA -->
@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalTambahNama" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6 fw-bold">Form Perubahan Nama Hukum</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('nama.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username Discord Pemohon</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Identitas Lama</label>
                        <input type="text" class="form-control" name="nama_lama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Baru yang Diajukan</label>
                        <input type="text" class="form-control" name="nama_baru" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Alasan Logis Perubahan</label>
                        <textarea class="form-control" name="alasan_perubahan" rows="3" required placeholder="Tulis alasan..."></textarea>
                    </div>
                    <input type="hidden" name="lampiran_pendukung" value="-">
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Sahkan Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
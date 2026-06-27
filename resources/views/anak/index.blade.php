@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-baby me-2"></i>Registrasi & Pendataan Anak</h5>
        @if(Auth::user()->role !== 'Viewer')
        <button type="button" class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahAnak">
            <i class="fa-solid fa-plus me-1"></i> Catat Anak Baru
        </button>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="align-middle">Nama Anak</th>
                        <th class="align-middle">TTL</th>
                        <th class="align-middle">Jenis Kelamin</th>
                        <th class="align-middle">Nama Orang Tua</th>
                        <th class="align-middle">Alamat</th>
                        <th class="align-middle">Petugas Pendata</th>
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $anak = \App\Models\PendataanAnak::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($anak as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="fw-bold text-primary align-middle">{{ $row->nama_anak }}</td>
                        <td class="align-middle">{{ $row->tempat_lahir }}, {{ date('d/m/Y', strtotime($row->tanggal_lahir)) }}</td>
                        <td class="align-middle">{{ $row->jenis_kelamin }}</td>
                        <td class="align-middle">{{ $row->nama_orang_tua }}<br><small class="text-muted">{{ $row->username }}</small></td>
                        <td class="align-middle">{{ $row->alamat }}</td>
                        <td class="align-middle"><span class="badge bg-light text-dark border">{{ $row->petugas_pendata }}</span></td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-info btn-sm text-white mb-1" data-bs-toggle="modal" data-bs-target="#modalEditAnak{{ $row->id }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('anak.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus data anak ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- MODAL EDIT ANAK -->
                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditAnak{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold">Edit Data Anak</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('anak.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Anak</label>
                                            <input type="text" class="form-control" name="nama_anak" value="{{ $row->nama_anak }}" required>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-muted">Tempat Lahir</label>
                                                <input type="text" class="form-control" name="tempat_lahir" value="{{ $row->tempat_lahir }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-muted">Tanggal Lahir</label>
                                                <input type="date" class="form-control" name="tanggal_lahir" value="{{ $row->tanggal_lahir }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Jenis Kelamin</label>
                                            <select class="form-select" name="jenis_kelamin" required>
                                                <option value="Laki-laki" {{ $row->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="Perempuan" {{ $row->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Orang Tua</label>
                                            <input type="text" class="form-control" name="nama_orang_tua" value="{{ $row->nama_orang_tua }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Username Discord</label>
                                            <input type="text" class="form-control" name="username" value="{{ $row->username }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Alamat</label>
                                            <textarea class="form-control" name="alamat" rows="2" required>{{ $row->alamat }}</textarea>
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data anak terdata.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH ANAK -->
@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalTambahAnak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6 fw-bold">Input Data Kelahiran Anak</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('anak.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Lengkap Anak</label>
                        <input type="text" class="form-control" name="nama_anak" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted">Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" required value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Jenis Kelamin</label>
                        <select class="form-select" name="jenis_kelamin" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Orang Tua</label>
                        <input type="text" class="form-control" name="nama_orang_tua" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username Discord Pemohon</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Alamat Rumah</label>
                        <textarea class="form-control" name="alamat" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-user-gear me-2"></i>Manajemen Database Pegawai</h5>
        
        @if(Auth::user()->role !== 'Viewer')
        <button type="button" class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Pegawai
        </button>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Resmi</th>
                        <th>Jabatan</th>
                        <th>Roblox</th>
                        <th>Discord</th>
                        <th>Batch</th>
                        <th>Status</th>
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pegawai = \App\Models\Pegawai::orderBy('nama', 'asc')->get();
                        $no = 1;
                    @endphp
                    @foreach($pegawai as $row)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="fw-bold text-primary">{{ $row->nama }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $row->jabatan }}</span></td>
                        <td>{{ $row->username_roblox }}</td>
                        <td><code>{{ $row->username_discord }}</code></td>
                        <td>{{ $row->batch }}</td>
                        <td class="text-center">
                            @if($row->status == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @elseif($row->status == 'Demisioner')
                                <span class="badge bg-warning text-dark">Demisioner</span>
                            @else
                                <span class="badge bg-danger">Dipecat</span>
                            @endif
                        </td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info text-white me-1" data-bs-toggle="modal" data-bs-target="#modalEditPegawai{{ $row->id }}"><i class="fa-solid fa-pen"></i></button>
                            <form action="{{ route('pegawai.destroy', $row->id) }}" method="POST" onsubmit="return confirm('PERINGATAN! Menghapus pegawai akan mereset dan menghapus seluruh data absensi terkait secara permanen. Lanjutkan?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <div class="modal fade" id="modalEditPegawai{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold">Ubah Status & Jabatan Pegawai</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('pegawai.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Pegawai</label>
                                            <input type="text" class="form-control" value="{{ $row->nama }}" disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Jabatan</label>
                                            <select class="form-select" name="jabatan" required>
                                                <option value="Head" {{ $row->jabatan == 'Head' ? 'selected' : '' }}>Head</option>
                                                <option value="Deputy" {{ $row->jabatan == 'Deputy' ? 'selected' : '' }}>Deputy</option>
                                                <option value="Sekretaris" {{ $row->jabatan == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                                <option value="Kepala divisi" {{ $row->jabatan == 'Kepala divisi' ? 'selected' : '' }}>Kepala divisi</option>
                                                <option value="Staff" {{ $row->jabatan == 'Staff' ? 'selected' : '' }}>Staff</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Status Operasional (Poin 9)</label>
                                            <select class="form-select" name="status" required>
                                                <option value="Aktif" {{ $row->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Demisioner" {{ $row->status == 'Demisioner' ? 'selected' : '' }}>Demisioner</option>
                                                <option value="Dipecat" {{ $row->status == 'Dipecat' ? 'selected' : '' }}>Dipecat</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-info btn-sm text-white rounded-3">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6 fw-bold">Tambah Anggota Pegawai Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Lengkap IC</label>
                        <input type="text" class="form-control" name="nama" required placeholder="Misal: Clayton De Victoria">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Jabatan Sektor</label>
                        <select class="form-select" name="jabatan" required>
                            <option value="Staff" selected>Staff</option>
                            <option value="Kepala divisi">Kepala divisi</option>
                            <option value="Sekretaris">Sekretaris</option>
                            <option value="Deputy">Deputy</option>
                            <option value="Head">Head</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username Roblox</label>
                        <input type="text" class="form-control" name="username_roblox" required placeholder="Username Rblx...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username Discord</label>
                        <input type="text" class="form-control" name="username_discord" required placeholder="Username Discord...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Batch Kelulusan</label>
                        <input type="text" class="form-control" name="batch" required placeholder="Misal: Batch 4">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3">Daftarkan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
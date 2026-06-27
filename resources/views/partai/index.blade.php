@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-check-to-slot me-2"></i>Registrasi Partai Politik (Parpol)</h5>
        @if(Auth::user()->role !== 'Viewer')
        <button type="button" class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahPartai">
            <i class="fa-solid fa-plus me-1"></i> Daftarkan Parpol
        </button>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="align-middle">Nama Partai</th>
                        <th class="align-middle">Ketua Umum</th>
                        <th class="align-middle text-center">Jumlah Anggota</th>
                        <th class="align-middle">Alamat Sekretariat</th>
                        <th class="align-middle">Staff Penanggung Jawab</th>
                        <th class="align-middle text-center">Status Hukum</th>
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $partai = \App\Models\PartaiPolitik::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($partai as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="fw-bold text-uppercase text-primary align-middle">{{ $row->nama_partai }}</td>
                        <td class="align-middle">{{ $row->nama_ketua }} <br><small class="text-muted">@if(empty($row->username)) - @else {{ $row->username }} @endif</small></td>
                        <td class="text-center fw-bold align-middle">{{ number_format($row->jumlah_anggota) }} Orang</td>
                        <td class="align-middle">{{ $row->alamat_sekretariat }}</td>
                        <td class="align-middle">{{ $row->penanggung_jawab }}</td>
                        <td class="text-center align-middle">
                            <span class="badge {{ $row->status == 'Aktif' ? 'bg-success' : 'bg-danger' }}">{{ $row->status }}</span>
                        </td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-info btn-sm text-white mb-1" data-bs-toggle="modal" data-bs-target="#modalEditPartai{{ $row->id }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('partai.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus legalitas Partai Politik ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- MODAL EDIT PARTAI -->
                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditPartai{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold">Edit Partai Politik</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('partai.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Partai</label>
                                            <input type="text" class="form-control" name="nama_partai" value="{{ $row->nama_partai }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Ketua Umum</label>
                                            <input type="text" class="form-control" name="nama_ketua" value="{{ $row->nama_ketua }}" required>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-muted">Discord Ketua</label>
                                                <input type="text" class="form-control" name="username" value="{{ $row->username }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-muted">Jml Anggota</label>
                                                <input type="number" class="form-control" name="jumlah_anggota" value="{{ $row->jumlah_anggota }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Alamat Sekretariat</label>
                                            <input type="text" class="form-control" name="alamat_sekretariat" value="{{ $row->alamat_sekretariat }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Status Hukum</label>
                                            <select class="form-select" name="status" required>
                                                <option value="Aktif" {{ $row->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Dibekukan" {{ $row->status == 'Dibekukan' ? 'selected' : '' }}>Dibekukan</option>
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada Partai Politik resmi terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PARTAI -->
@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalTambahPartai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fs-6 fw-bold">Pendaftaran Aliansi Partai Politik</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('partai.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Resmi Partai Politik</label>
                        <input type="text" class="form-control" name="nama_partai" required placeholder="Misal: PARTAI MAJU BERSAMA">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Ketua Umum Partai</label>
                        <input type="text" class="form-control" name="nama_ketua" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Username Discord Ketua</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Jumlah Anggota Awal Koalisi</label>
                        <input type="number" class="form-control" name="jumlah_anggota" required value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Alamat Kantor Sekretariat</label>
                        <textarea class="form-control" name="alamat_sekretariat" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Daftarkan Parpol</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
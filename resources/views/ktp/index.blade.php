@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-primary"><i class="fa-solid fa-id-card me-2"></i>Data Layanan KTP</h5>
        
        @if(Auth::user()->role !== 'Viewer')
        <div>
            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark" data-bs-toggle="modal" data-bs-target="#modalBulkKtp">
                <i class="fa-solid fa-paste me-1"></i> Smart Paste KTP (Unlimited)
            </button>
        </div>
        @endif
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="align-middle">Nama Pemohon</th>
                        <th class="align-middle">TTL</th>
                        <th class="align-middle">Jenis KTP</th>
                        <th class="align-middle">Penanggung Jawab</th>
                        <th class="align-middle">Tanggal Input</th>
                        <th class="align-middle text-center">Status</th>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $ktp_data = \App\Models\LayananKtp::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($ktp_data as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="align-middle">
                            <span class="fw-bold text-primary">{{ $row->nama_lengkap }}</span><br>
                            <small class="text-muted"><i class="fa-brands fa-discord"></i> {{ $row->username }}</small>
                        </td>
                        <td class="align-middle">
                            @if($row->tempat_lahir === '-')
                                <span class="text-muted">-</span>
                            @else
                                {{ $row->tempat_lahir }}
                            @endif
                        </td>
                        <td class="align-middle">
                            @if($row->keterangan_ganti == 'Baru')
                                <span class="badge bg-success">KTP Baru</span>
                            @else
                                <span class="badge bg-info text-dark">Ganti: {{ $row->keterangan_ganti }}</span>
                            @endif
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
                            <button type="button" class="btn btn-info btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#modalEditKtp{{ $row->id }}" title="Edit Data">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            
                            <form action="{{ route('ktp.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data KTP ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditKtp{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Data Layanan KTP</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('ktp.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                            <input type="text" class="form-control" name="nama_lengkap" value="{{ $row->nama_lengkap }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Tempat / Tanggal Lahir (Format Bebas)</label>
                                            <input type="text" class="form-control" name="tempat_lahir" value="{{ $row->tempat_lahir }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Username Discord/Roblox</label>
                                            <input type="text" class="form-control" name="username" value="{{ $row->username }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Jenis Pengajuan (Poin 3)</label>
                                            <select class="form-select" name="keterangan_ganti" required>
                                                <option value="Baru" {{ $row->keterangan_ganti == 'Baru' ? 'selected' : '' }}>KTP Baru</option>
                                                <option value="Nama" {{ $row->keterangan_ganti == 'Nama' ? 'selected' : '' }}>Ganti Nama</option>
                                                <option value="Marga" {{ $row->keterangan_ganti == 'Marga' ? 'selected' : '' }}>Ganti Marga</option>
                                                <option value="Tempat Lahir" {{ $row->keterangan_ganti == 'Tempat Lahir' ? 'selected' : '' }}>Ganti Tempat Lahir</option>
                                                <option value="Tanggal Lahir" {{ $row->keterangan_ganti == 'Tanggal Lahir' ? 'selected' : '' }}>Ganti Tanggal Lahir</option>
                                                <option value="Tahun Lahir" {{ $row->keterangan_ganti == 'Tahun Lahir' ? 'selected' : '' }}>Ganti Tahun Lahir</option>
                                            </select>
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
                                        <button type="submit" class="btn btn-info btn-sm text-white"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data layanan KTP.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalBulkKtp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-paste me-2"></i>Paste Data KTP Lapangan (Format Baru)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('ktp.storeBulk') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> Sistem akan otomatis memisahkan puluhan form yang digabung. Sistem otomatis memblokir pengajuan ganti KTP jika user sudah ganti 3x.
                    </div>
                    <textarea class="form-control font-monospace" name="bulk_data" rows="15" required placeholder="Paste format KTP Baru maupun Ganti KTP di sini..."></textarea>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold"><i class="fa-solid fa-microchip me-1"></i> Ekstrak & Simpan KTP</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
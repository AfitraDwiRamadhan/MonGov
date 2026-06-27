@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-warning"><i class="fa-solid fa-ring me-2"></i>Data Akta Nikah Terdaftar</h5>
        
        @if(Auth::user()->role !== 'Viewer')
        <div>
            <button type="button" class="btn btn-dark btn-sm fw-bold text-warning" data-bs-toggle="modal" data-bs-target="#modalBulkNikah">
                <i class="fa-solid fa-paste me-1"></i> Smart Paste Akta Nikah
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
                        <th class="align-middle">Mempelai Pria</th>
                        <th class="align-middle">Mempelai Wanita</th>
                        <th class="align-middle">Tgl Pengajuan</th>
                        <th class="align-middle">Staff Penanggung Jawab</th>
                        <th class="align-middle text-center">Status</th>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $nikah_data = \App\Models\AktaNikah::orderBy('id', 'desc')->get();
                        $no = 1;
                    @endphp
                    @forelse($nikah_data as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="align-middle">
                            <span class="fw-bold text-primary">{{ $row->nama_laki_laki }}</span><br>
                            <small class="text-muted"><i class="fa-solid fa-gamepad me-1"></i>{{ $row->username_roblox_laki_laki }}</small><br>
                            <small class="text-muted"><i class="fa-brands fa-discord me-1"></i>{{ $row->username_discord_laki_laki }}</small>
                        </td>
                        <td class="align-middle">
                            <span class="fw-bold text-danger">{{ $row->nama_perempuan }}</span><br>
                            <small class="text-muted"><i class="fa-solid fa-gamepad me-1"></i>{{ $row->username_roblox_perempuan }}</small><br>
                            <small class="text-muted"><i class="fa-brands fa-discord me-1"></i>{{ $row->username_discord_perempuan }}</small>
                        </td>
                        <td class="align-middle fw-semibold">{{ date('d M Y', strtotime($row->tanggal_pengajuan)) }}</td>
                        <td class="align-middle"><span class="badge bg-light text-dark border"><i class="fa-solid fa-user-tie me-1"></i>{{ $row->staff_lapangan }}</span></td>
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
                            <button type="button" class="btn btn-info btn-sm text-white mb-1" data-bs-toggle="modal" data-bs-target="#modalEditNikah{{ $row->id }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('nikah.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Batalkan/Hapus data Akta Nikah ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-1"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- MODAL EDIT AKTA NIKAH -->
                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditNikah{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Data Akta Nikah</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('nikah.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="row">
                                            <!-- Pria -->
                                            <div class="col-md-6 mb-3">
                                                <h6 class="fw-bold text-primary border-bottom pb-2">Data Mempelai Pria</h6>
                                                <label class="form-label small text-muted mt-2">Nama IC Laki-laki</label>
                                                <input type="text" class="form-control mb-2" name="nama_laki_laki" value="{{ $row->nama_laki_laki }}" required>
                                                <label class="form-label small text-muted">Roblox (Pria)</label>
                                                <input type="text" class="form-control mb-2" name="username_roblox_laki_laki" value="{{ $row->username_roblox_laki_laki }}" required>
                                                <label class="form-label small text-muted">Discord (Pria)</label>
                                                <input type="text" class="form-control" name="username_discord_laki_laki" value="{{ $row->username_discord_laki_laki }}" required>
                                            </div>
                                            <!-- Wanita -->
                                            <div class="col-md-6 mb-3">
                                                <h6 class="fw-bold text-danger border-bottom pb-2">Data Mempelai Wanita</h6>
                                                <label class="form-label small text-muted mt-2">Nama IC Perempuan</label>
                                                <input type="text" class="form-control mb-2" name="nama_perempuan" value="{{ $row->nama_perempuan }}" required>
                                                <label class="form-label small text-muted">Roblox (Wanita)</label>
                                                <input type="text" class="form-control mb-2" name="username_roblox_perempuan" value="{{ $row->username_roblox_perempuan }}" required>
                                                <label class="form-label small text-muted">Discord (Wanita)</label>
                                                <input type="text" class="form-control" name="username_discord_perempuan" value="{{ $row->username_discord_perempuan }}" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label small fw-semibold text-muted">Tanggal Pengajuan</label>
                                                <input type="date" class="form-control" name="tanggal_pengajuan" value="{{ $row->tanggal_pengajuan }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label small fw-semibold text-muted">Status</label>
                                                <select class="form-select" name="status" required>
                                                    <option value="Pending" {{ $row->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="Proses" {{ $row->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                    <option value="Selesai" {{ $row->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="Ditolak" {{ $row->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                </select>
                                            </div>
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data pengajuan Akta Nikah.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL SMART PASTE AKTA NIKAH -->
@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalBulkNikah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-warning">
                <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-paste me-2"></i>Smart Block Parser Akta Nikah (Format Baru)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('nikah.storeBulk') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning py-2 border-warning" style="font-size: 0.85rem;">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Mesin mendeteksi data Laki-Laki dan Perempuan berdasarkan label. Pastikan format <code>Nama IC Laki-Laki :</code> dan <code>Nama IC Perempuan :</code> diketik dengan benar.
                    </div>
                    <textarea class="form-control font-monospace" name="bulk_data" rows="18" required placeholder="Nama IC Perempuan  : &#10;Username  (Rblx)  : &#10;Username (Discord)  : &#10;&#10;Nama IC Laki-Laki  : &#10;..."></textarea>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark text-warning fw-bold"><i class="fa-solid fa-microchip me-1"></i> Ekstrak & Terbitkan Akta</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0 fw-bold text-primary"><i class="fa-solid fa-clock-history me-2"></i>Log Absensi & Duty Pegawai</h5>
        
        @if(Auth::user()->role !== 'Viewer')
        <div>
            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark me-2" data-bs-toggle="modal" data-bs-target="#modalBulkAbsensi">
                <i class="fa-solid fa-paste me-1"></i> Paste Absensi Lapangan
            </button>
        </div>
        @endif
    </div>
    <div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form action="{{ route('absensi.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-5">
                    <label for="filter_periode" class="form-label font-weight-bold text-dark">
                        <i class="fas fa-filter text-warning"></i> Filter Berdasarkan Periode Waktu:
                    </label>
                    <select name="filter_periode" class="form-control border-warning" onchange="this.form.submit()">
                        <option value="">-- Tampilkan Semua Data Absensi --</option>
                        @foreach($list_periode as $periode)
                            <option value="{{ $periode }}" {{ request('filter_periode') == $periode ? 'selected' : '' }}>
                                {{ $periode }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered w-100" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center align-middle">No</th>
                        <th class="align-middle">Nama Petugas</th>
                        <th class="align-middle">Layanan / Target</th>
                        <th class="align-middle">Jam Kerja</th>
                        <th class="align-middle">Durasi</th>
                        <th class="align-middle text-end">Tarif/Jam</th>
                        <th class="align-middle text-end">Total Gaji</th>
                        <th class="align-middle">Waktu Input / Periode</th>
                        @if(Auth::user()->role !== 'Viewer')
                        <th class="text-center align-middle"><i class="fa-solid fa-gear"></i></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        // FIX: Hapus query pemanggil $absensi di sini agar Filter dari Controller bisa masuk
                        $no = 1;
                    @endphp
                    @forelse($absensi as $row)
                    <tr>
                        <td class="text-center align-middle">{{ $no++ }}</td>
                        <td class="fw-bold align-middle">{{ $row->nama_petugas }}</td>
                        <td class="align-middle">
                            {{ $row->nama_warga }}<br>
                            <small class="text-muted"><i class="fa-solid fa-tag me-1"></i>{{ $row->jenis_layanan }}</small>
                        </td>
                        <td class="align-middle"><span class="badge bg-light text-dark border">{{ date('H:i', strtotime($row->jam_masuk)) }} - {{ date('H:i', strtotime($row->jam_keluar)) }}</span></td>
                        <td class="align-middle">{{ $row->durasi }} Jam</td>
                        <td class="text-end text-muted align-middle">Rp {{ number_format($row->biaya_masuk, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-success align-middle">Rp {{ number_format($row->total_gaji, 0, ',', '.') }}</td>
                        
                        <td class="align-middle">
                            <div class="fw-bold text-success">
                                <i class="fa-solid fa-calendar-check me-1"></i> {{ date('d M Y', strtotime($row->waktu_input)) }}
                            </div>
                            <div class="small text-muted" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-layer-group me-1"></i> {{ $row->tanggal }}
                            </div>
                        </td>
                        
                        @if(Auth::user()->role !== 'Viewer')
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-info btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#modalEditAbsen{{ $row->id }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('absensi.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus log absensi ini?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    @if(Auth::user()->role !== 'Viewer')
                    <div class="modal fade" id="modalEditAbsen{{ $row->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fs-6 fw-bold">Edit Log Absensi #{{ $row->id }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('absensi.update', $row->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted fw-semibold">Tanggal / Periode</label>
                                            <input type="text" class="form-control" name="tanggal" value="{{ $row->tanggal }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label small text-muted fw-semibold">Jam Masuk</label>
                                                <input type="time" class="form-control" name="jam_masuk" value="{{ date('H:i', strtotime($row->jam_masuk)) }}" required>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="form-label small text-muted fw-semibold">Jam Keluar</label>
                                                <input type="time" class="form-control" name="jam_keluar" value="{{ date('H:i', strtotime($row->jam_keluar)) }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted fw-semibold">Nama Warga / Keterangan</label>
                                            <input type="text" class="form-control" name="nama_warga" value="{{ $row->nama_warga }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted fw-semibold">Jenis Layanan</label>
                                            <input type="text" class="form-control" name="jenis_layanan" value="{{ $row->jenis_layanan }}">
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
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data absensi yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(Auth::user()->role !== 'Viewer')
<div class="modal fade" id="modalBulkAbsensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fs-6 fw-bold"><i class="fa-solid fa-calculator me-2"></i>Smart Parser Absensi Lapangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('absensi.storeBulk') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Tanggal Kerja Global</label>
                        <input type="text" name="tanggal_global" class="form-control" placeholder="Contoh: 21 Juni 2026 - 27 Juni 2026" required>
                    </div>
                    <div class="alert alert-info py-2 small">
                        <i class="fa-solid fa-circle-info me-1"></i> Paste log absensi langsung dari Discord. Tarif otomatis menyesuaikan pangkat pegawai yang masih berstatus Aktif.
                    </div>
                    <textarea class="form-control font-monospace" name="bulk_data" rows="12" required placeholder="Nama IC : Maylaf Arthe Nouma&#10;Keterangan : Pembuatan absensi gov&#10;Total Jam Duty : 21.41 - 00.22 Wita"></textarea>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Proses & Injeksi Absensi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
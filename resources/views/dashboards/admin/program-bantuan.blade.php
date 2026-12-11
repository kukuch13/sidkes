@extends('layouts.admin')
@section('page_title', 'Manajemen Program Bantuan')
@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Program Bansos Aktif</h6>
        <button class="btn btn-sm btn-primary bg-teal border-0" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Buat Program Baru
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Program</th>
                        <th>Sumber Dana</th>
                        <th>Periode / Tahun</th>
                        <th>Kuota / Terisi</th>
                        <th>Status</th>
                        <th class="pe-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($programs ?? []) as $p)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $p->nama_program }}</td>
                        <td>{{ $p->sumber_dana }}</td>
                        <td>{{ $p->periode_tahun }}</td>
                        <td>{{ $p->kuota }} / {{ $p->terisi }} KPM</td>
                        <td>
                            @if($p->status == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-secondary">Selesai</span>
                            @endif
                        </td>
                        <td class="pe-4 text-center">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id_bantuan }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.program.destroy', $p->id_bantuan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit{{ $p->id_bantuan }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.program.update', $p->id_bantuan) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Program</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-start">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Program</label>
                                            <input type="text" name="nama_program" class="form-control" value="{{ $p->nama_program }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Sumber Dana</label>
                                            <input type="text" name="sumber_dana" class="form-control" value="{{ $p->sumber_dana }}" required>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Periode Tahun</label>
                                                <input type="number" name="periode_tahun" class="form-control" value="{{ $p->periode_tahun }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Maksimal Kuota</label>
                                                <input type="number" name="kuota" class="form-control" value="{{ $p->kuota }}" required>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Terisi (KPM)</label>
                                                <input type="number" name="terisi" class="form-control" value="{{ $p->terisi }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="Aktif" {{ $p->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                    <option value="Selesai" {{ $p->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary bg-teal border-0">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada program bantuan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <div>{{ isset($programs) ? $programs->links() : '' }}</div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.program') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Buat Program Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Nama Program</label>
                        <input type="text" name="nama_program" class="form-control" placeholder="Contoh: BLT Dana Desa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sumber Dana</label>
                        <input type="text" name="sumber_dana" class="form-control" placeholder="Contoh: Dana Desa (DD)" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Periode Tahun</label>
                            <input type="number" name="periode_tahun" class="form-control" value="2026" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Maksimal Kuota</label>
                            <input type="number" name="kuota" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success bg-teal">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
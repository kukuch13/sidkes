@extends('layouts.admin')
@section('page_title', 'Data Warga (DTKS)')
@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi kesalahan input data. Periksa kembali form Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Daftar Warga Prasejahtera</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.warga.validation') }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-person-check me-1"></i> Validasi Pengajuan
                    @if(($pendingWargaCount ?? 0) > 0)
                        <span class="badge bg-danger ms-1">{{ $pendingWargaCount }}</span>
                    @endif
                </a>
                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                    <i class="bi bi-file-earmark-excel me-1"></i> Import Excel / CSV
                </button>
                <button class="btn btn-sm btn-success bg-teal" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data Baru
                </button>
            </div>
        </div>

        <div class="card-body p-0">
            <!-- Form Pencarian & Filter dengan aman terhadap nilai kosong -->
            <form action="{{ route('admin.warga') }}" method="GET" class="p-3 bg-light border-bottom d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control form-control-sm w-25" placeholder="Cari NIK, KK, atau Nama..." value="{{ $search ?? '' }}">
                <select name="rt" class="form-select form-select-sm w-auto">
                    <option value="">Semua RT/RW</option>
                    <option value="RT 01" {{ (($rt ?? '') == 'RT 01') ? 'selected' : '' }}>RT 01</option>
                    <option value="RT 02" {{ (($rt ?? '') == 'RT 02') ? 'selected' : '' }}>RT 02</option>
                    <option value="RT 03" {{ (($rt ?? '') == 'RT 03') ? 'selected' : '' }}>RT 03</option>
                </select>
                <select name="status" class="form-select form-select-sm w-auto">
                    <option value="">Semua Status Validasi</option>
                    <option value="Pending" {{ (($status ?? '') == 'Pending') ? 'selected' : '' }}>Menunggu Validasi</option>
                    <option value="Disetujui" {{ (($status ?? '') == 'Disetujui') ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ (($status ?? '') == 'Ditolak') ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="btn btn-sm btn-secondary"><i class="bi bi-search me-1"></i> Cari</button>
                @if(($search ?? '') || ($rt ?? '') || ($status ?? ''))
                    <a href="{{ route('admin.warga') }}" class="btn btn-sm btn-outline-dark">Reset</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No. KK</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Alamat / RT</th>
                            <th>Pengajuan / Validasi (WIB)</th>
                            <th>Status Ekonomi</th>
                            <th>Status Validasi</th>
                            <th class="pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($wargas ?? []) as $w)
                            @php($submittedAt = $w->tanggal_pengajuan ?? $w->created_at)
                            <tr>
                                <td class="ps-4">{{ $w->no_kk }}</td>
                                <td>{{ $w->nik }}</td>
                                <td class="fw-bold">{{ $w->nama_lengkap }}</td>
                                <td>{{ $w->alamat_rt }}</td>
                                <td class="text-nowrap small">
                                    <div>
                                        <span class="text-muted">Diajukan:</span>
                                        {{ $submittedAt?->format('d-m-Y H:i') ?? '-' }}
                                        @if($submittedAt) WIB @endif
                                    </div>
                                    @if($w->tanggal_validasi)
                                        <div class="text-success mt-1">
                                            <span class="text-muted">Validasi:</span>
                                            {{ $w->tanggal_validasi->format('d-m-Y H:i') }} WIB
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($w->status_ekonomi == 'Sangat Miskin')
                                        <span class="badge bg-danger">Sangat Miskin</span>
                                    @elseif($w->status_ekonomi == 'Miskin')
                                        <span class="badge bg-warning text-dark">Miskin</span>
                                    @else
                                        <span class="badge bg-secondary">Rentan Miskin</span>
                                    @endif
                                </td>
                                <td>
                                    @if($w->status_validasi === 'Disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($w->status_validasi === 'Ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                                    @endif
                                    <div class="small text-muted mt-1">{{ $w->sumber_data ?? 'Admin Desa' }}</div>
                                </td>
                                <td class="pe-4 text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $w->id_warga }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('admin.warga.destroy', $w->id_warga) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Warga -->
                            <div class="modal fade" id="modalEdit{{ $w->id_warga }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.warga.update', $w->id_warga) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Data Warga</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label">Nomor KK</label>
                                                    <input type="text" name="no_kk" class="form-control" value="{{ $w->no_kk }}" required maxlength="16">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">NIK</label>
                                                    <input type="text" name="nik" class="form-control" value="{{ $w->nik }}" required maxlength="16">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" class="form-control" value="{{ $w->nama_lengkap }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Alamat / RT</label>
                                                    <input type="text" name="alamat_rt" class="form-control" value="{{ $w->alamat_rt }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status Ekonomi</label>
                                                    <select name="status_ekonomi" class="form-select" required>
                                                        <option value="Sangat Miskin" {{ $w->status_ekonomi == 'Sangat Miskin' ? 'selected' : '' }}>Sangat Miskin</option>
                                                        <option value="Miskin" {{ $w->status_ekonomi == 'Miskin' ? 'selected' : '' }}>Miskin</option>
                                                        <option value="Rentan Miskin" {{ $w->status_ekonomi == 'Rentan Miskin' ? 'selected' : '' }}>Rentan Miskin</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary bg-teal border-0">Simpan Perubahan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data warga yang tersimpan di database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Menampilkan data warga prasejahtera Desa Kemurang Wetan</small>
                <div>{{ isset($wargas) ? $wargas->links() : '' }}</div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data Baru -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.warga') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Data Warga Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="form-label">Nomor KK</label>
                            <input type="text" name="no_kk" class="form-control" placeholder="16 digit No KK..." required maxlength="16">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" placeholder="16 digit NIK..." required maxlength="16">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap warga..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat / RT</label>
                            <input type="text" name="alamat_rt" class="form-control" placeholder="Contoh: RT 01 / RW 01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Ekonomi</label>
                            <select name="status_ekonomi" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Status --</option>
                                <option value="Sangat Miskin">Sangat Miskin</option>
                                <option value="Miskin">Miskin</option>
                                <option value="Rentan Miskin">Rentan Miskin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success bg-teal">Simpan Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import Excel / CSV -->
    <div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.warga.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Import Data Warga (Excel/CSV)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle-fill me-1"></i> Pastikan format file berupa <strong>CSV</strong> dengan urutan kolom tanpa baris header teks: <br>
                            <code>No. KK | NIK | Nama Lengkap | Alamat/RT | Status Ekonomi</code>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih File (.csv / .txt)</label>
                            <input type="file" name="file_excel" class="form-control" accept=".csv, .txt, .xlsx, .xls" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success bg-teal"><i class="bi bi-upload me-1"></i> Upload & Import</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

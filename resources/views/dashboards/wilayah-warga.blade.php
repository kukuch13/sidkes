@extends('layouts.dashboard')
@php($roleLabel = $wilayah?->jenis === 'RW' ? 'Ketua RW' : 'Ketua RT')

@section('role_name', $roleLabel)
@section('page_title', 'Input Warga DTKS')

@section('sidebar_menu')
    <a href="{{ $wilayah?->jenis === 'RW' ? route('dashboard.rw') : route('dashboard.rt') }}" class="mb-2">
        <i class="bi bi-speedometer2 me-2"></i> Beranda {{ $wilayah?->jenis ?? 'Wilayah' }}
    </a>
    <a href="{{ route('dashboard.warga') }}" class="active mb-2">
        <i class="bi bi-people me-2"></i> Input Warga DTKS
    </a>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Data belum tersimpan.</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(! $wilayah)
        <div class="alert alert-warning border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Akun ini belum terhubung dengan master wilayah Ketua RT/RW. Hubungi admin desa.
        </div>
    @else
        <div class="alert alert-info border-0 shadow-sm">
            <div class="fw-bold mb-1"><i class="bi bi-shield-check me-2"></i>Pengajuan DTKS {{ $wilayah->kode_wilayah }}</div>
            <div class="small">Data hanya dapat diajukan untuk alamat yang mencantumkan wilayah <strong>{{ $wilayah->kode_wilayah }}</strong>. Admin desa akan memeriksa data sebelum masuk ke DTKS aktif.</div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3">
                    <i class="bi bi-list-check me-2 text-teal"></i>Kriteria Data yang Wajib Diinput
                </div>
                <div class="card-body small">
                    <div class="row g-2">
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Identitas: No. KK, NIK, nama, jenis kelamin, tanggal lahir</div>
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Domisili: alamat lengkap dan RT/RW wilayah pengusul</div>
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Kondisi keluarga: status perkawinan dan jumlah tanggungan</div>
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Kondisi ekonomi: pekerjaan, penghasilan, dan status ekonomi</div>
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Kondisi tempat tinggal: kepemilikan dan kondisi rumah</div>
                        <div class="col-md-6"><i class="bi bi-check2 text-success me-1"></i>Catatan lapangan untuk membantu pemeriksaan admin</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body">
                    <div class="fw-bold mb-2"><i class="bi bi-info-circle me-2 text-warning"></i>Alur Validasi</div>
                    <ol class="small mb-0 ps-3">
                        <li>Ketua RT/RW mengirim data.</li>
                        <li>Data berstatus <strong>Menunggu Validasi</strong>.</li>
                        <li>Admin desa memeriksa dan menyetujui/menolak.</li>
                        <li>Data disetujui masuk ke DTKS aktif.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <h6 class="mb-1 fw-bold">Data Warga Wilayah Saya</h6>
                <small class="text-muted">Pantau pengajuan dan hasil validasi admin desa.</small>
            </div>
            @if($wilayah)
                <button class="btn btn-success bg-teal border-0" data-bs-toggle="modal" data-bs-target="#modalTambahWarga">
                    <i class="bi bi-plus-lg me-1"></i> Input Warga DTKS
                </button>
            @endif
        </div>

        <form action="{{ route('dashboard.warga') }}" method="GET" class="p-3 bg-light border-bottom d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control" style="max-width: 360px" placeholder="Cari NIK, KK, atau nama..." value="{{ $search }}">
            <select name="status" class="form-select" style="max-width: 220px">
                <option value="">Semua Status</option>
                <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                <option value="Disetujui" {{ $status === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="bi bi-search me-1"></i>Cari</button>
            @if($search !== '' || $status !== '')
                <a href="{{ route('dashboard.warga') }}" class="btn btn-outline-dark">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No.</th>
                        <th>Pengajuan (WIB)</th>
                        <th>Identitas Warga</th>
                        <th>Wilayah</th>
                        <th>Kriteria DTKS</th>
                        <th>Status Validasi</th>
                        <th class="text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wargas as $warga)
                        @php($submittedAt = $warga->tanggal_pengajuan ?? $warga->created_at)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration + (($wargas->currentPage() - 1) * $wargas->perPage()) }}</td>
                            <td class="text-nowrap small">
                                <div>{{ $submittedAt?->format('d-m-Y') ?? '-' }}</div>
                                <div class="text-muted">
                                    {{ $submittedAt?->format('H:i') ?? '-' }} WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $warga->nama_lengkap }}</div>
                                <small class="text-muted">NIK {{ $warga->nik }} · KK {{ $warga->no_kk }}</small>
                            </td>
                            <td>{{ $warga->alamat_rt }}</td>
                            <td>
                                <div>{{ $warga->status_ekonomi ?: '-' }} · {{ $warga->jumlah_tanggungan ?? 0 }} tanggungan</div>
                                <small class="text-muted">{{ $warga->pekerjaan ?: '-' }} · Rumah {{ $warga->kondisi_rumah ?: '-' }}</small>
                            </td>
                            <td>
                                @if($warga->status_validasi === 'Disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($warga->status_validasi === 'Ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                    @if($warga->alasan_penolakan)
                                        <div class="small text-danger mt-1" title="{{ $warga->alasan_penolakan }}">{{ \Illuminate\Support\Str::limit($warga->alasan_penolakan, 65) }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                                @endif
                                @if($warga->tanggal_validasi)
                                    <div class="small text-muted mt-1">{{ $warga->tanggal_validasi->format('d-m-Y H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                @if(in_array($warga->status_validasi, ['Pending', 'Ditolak'], true))
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditWarga{{ $warga->id_warga }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('dashboard.warga.destroy', $warga->id_warga) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengajuan warga ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                @else
                                    <span class="text-muted small">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data warga pada wilayah ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white py-3">
            {{ $wargas->links() }}
        </div>
    </div>

    @if($wilayah)
        @include('dashboards.partials.form-warga-dtks', [
            'warga' => null,
            'formId' => 'modalTambahWarga',
            'formAction' => route('dashboard.warga.store'),
            'formMethod' => 'POST',
            'wilayah' => $wilayah,
            'rtOptions' => $rtOptions,
        ])

        @foreach($wargas as $warga)
            @if(in_array($warga->status_validasi, ['Pending', 'Ditolak'], true))
                @include('dashboards.partials.form-warga-dtks', [
                    'warga' => $warga,
                    'formId' => 'modalEditWarga' . $warga->id_warga,
                    'formAction' => route('dashboard.warga.update', $warga->id_warga),
                    'formMethod' => 'PUT',
                    'wilayah' => $wilayah,
                    'rtOptions' => $rtOptions,
                ])
            @endif
        @endforeach
    @endif
@endsection

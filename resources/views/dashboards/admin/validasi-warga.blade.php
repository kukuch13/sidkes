@extends('layouts.admin')

@section('page_title', 'Validasi Warga DTKS')

@section('content')
    <style>
        .warga-detail-label {
            color: #6c757d;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .03em;
            margin-bottom: .15rem;
            text-transform: uppercase;
        }
        .warga-detail-value { color: #212529; font-weight: 600; }
        .warga-detail-section { border: 1px solid #e9ecef; border-radius: .85rem; height: 100%; padding: 1rem; }
    </style>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Validasi gagal.</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="alert alert-warning border-0 shadow-sm">
        <i class="bi bi-info-circle-fill me-2"></i>
        Periksa identitas, domisili, kondisi ekonomi, tanggungan, serta kondisi rumah sebelum menyetujui data. Data yang disetujui akan masuk ke DTKS aktif dan dapat digunakan pada usulan bantuan.
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <h6 class="mb-1 fw-bold">Antrean Validasi Warga DTKS</h6>
                <small class="text-muted">Data diajukan oleh Ketua RT/RW dan menunggu pemeriksaan admin desa.</small>
            </div>
            <span class="badge bg-warning text-dark fs-6">{{ $wargas->total() }} Menunggu</span>
        </div>

        <form action="{{ route('admin.warga.validation') }}" method="GET" class="p-3 bg-light border-bottom d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari NIK, KK, nama, atau RT/RW..." value="{{ $search }}">
            <button type="submit" class="btn btn-secondary"><i class="bi bi-search me-1"></i>Cari</button>
            @if($search !== '')
                <a href="{{ route('admin.warga.validation') }}" class="btn btn-outline-dark">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Pengajuan (WIB)</th>
                        <th>Identitas</th>
                        <th>Domisili</th>
                        <th>Kondisi Keluarga & Ekonomi</th>
                        <th>Kondisi Rumah</th>
                        <th>Pengusul</th>
                        <th class="pe-3 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wargas as $warga)
                        @php($submittedAt = $warga->tanggal_pengajuan ?? $warga->created_at)
                        <tr>
                            <td class="ps-3 text-nowrap">
                                <div>{{ $submittedAt?->format('d-m-Y') ?? '-' }}</div>
                                <div class="small text-muted">
                                    {{ $submittedAt?->format('H:i') ?? '-' }} WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $warga->nama_lengkap }}</div>
                                <div class="small">NIK: {{ $warga->nik }}</div>
                                <div class="small text-muted">KK: {{ $warga->no_kk }} · {{ $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                <div class="small text-muted">Lahir: {{ $warga->tanggal_lahir?->format('d-m-Y') ?? '-' }}</div>
                            </td>
                            <td>
                                <div>{{ $warga->alamat_rt }}</div>
                                @if($warga->nomor_telepon)
                                    <div class="small text-muted">Telp: {{ $warga->nomor_telepon }}</div>
                                @endif
                            </td>
                            <td>
                                <div><strong>{{ $warga->status_ekonomi }}</strong></div>
                                <div class="small">{{ $warga->pekerjaan ?: '-' }}</div>
                                <div class="small text-muted">Rp {{ number_format((int) ($warga->penghasilan_bulanan ?? 0), 0, ',', '.') }} / bulan · {{ $warga->jumlah_tanggungan ?? 0 }} tanggungan</div>
                                <div class="small text-muted">{{ $warga->status_perkawinan ?: '-' }}</div>
                            </td>
                            <td>
                                <div>{{ $warga->kepemilikan_rumah ?: '-' }}</div>
                                <div class="small text-muted">{{ $warga->kondisi_rumah ?: '-' }}</div>
                                @if($warga->catatan_dtks)
                                    <div class="small mt-1" title="{{ $warga->catatan_dtks }}">{{ \Illuminate\Support\Str::limit($warga->catatan_dtks, 80) }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $warga->pengusul?->nama_tampilan ?? '-' }}</div>
                                <div class="small text-muted">{{ $warga->sumber_data }}</div>
                            </td>
                            <td class="pe-3 text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#modalDetailWarga{{ $warga->id_warga }}">
                                    <i class="bi bi-eye me-1"></i>Buka Detail
                                </button>
                                <form action="{{ route('admin.warga.approve', $warga->id_warga) }}" method="POST" class="mb-2" onsubmit="return confirm('Setujui data warga ini dan masukkan ke DTKS aktif?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-check-lg me-1"></i>Setujui</button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $warga->id_warga }}"><i class="bi bi-x-lg me-1"></i>Tolak</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-check2-circle fs-2 d-block mb-2 text-success"></i>
                                Tidak ada data warga yang menunggu validasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($wargas as $warga)
            <div class="modal fade" id="modalDetailWarga{{ $warga->id_warga }}" tabindex="-1" aria-labelledby="modalDetailWargaLabel{{ $warga->id_warga }}" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-bold" id="modalDetailWargaLabel{{ $warga->id_warga }}">
                                    <i class="bi bi-person-vcard text-primary me-2"></i>Detail Data Warga DTKS
                                </h5>
                                <div class="small text-muted">Fokus pemeriksaan sebelum validasi admin desa</div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <div class="h5 fw-bold mb-1">{{ $warga->nama_lengkap }}</div>
                                    <div class="small text-muted">Diajukan {{ $warga->tanggal_pengajuan?->format('d-m-Y H:i') ?? $warga->created_at?->format('d-m-Y H:i') ?? '-' }} WIB</div>
                                </div>
                                <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-hourglass-split me-1"></i>Menunggu Validasi</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <div class="warga-detail-section bg-white">
                                        <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-person-lines-fill text-primary me-2"></i>Identitas</h6>
                                        <div class="row g-3">
                                            <div class="col-sm-6"><div class="warga-detail-label">Nama Lengkap</div><div class="warga-detail-value">{{ $warga->nama_lengkap }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">NIK</div><div class="warga-detail-value">{{ $warga->nik ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Nomor KK</div><div class="warga-detail-value">{{ $warga->no_kk ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Jenis Kelamin</div><div class="warga-detail-value">{{ $warga->jenis_kelamin === 'L' ? 'Laki-laki' : ($warga->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Tanggal Lahir</div><div class="warga-detail-value">{{ $warga->tanggal_lahir?->format('d-m-Y') ?? '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Status Perkawinan</div><div class="warga-detail-value">{{ $warga->status_perkawinan ?: '-' }}</div></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="warga-detail-section bg-white">
                                        <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-geo-alt text-danger me-2"></i>Domisili & Pengusul</h6>
                                        <div class="row g-3">
                                            <div class="col-sm-6"><div class="warga-detail-label">Alamat / RT-RW</div><div class="warga-detail-value">{{ $warga->alamat_rt ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Nomor Telepon</div><div class="warga-detail-value">{{ $warga->nomor_telepon ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Nama Pengusul</div><div class="warga-detail-value">{{ $warga->pengusul?->nama_tampilan ?? '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Sumber Data</div><div class="warga-detail-value">{{ $warga->sumber_data ?: '-' }}</div></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="warga-detail-section bg-white">
                                        <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-bar-chart-line text-warning me-2"></i>Kondisi Keluarga & Ekonomi</h6>
                                        <div class="row g-3">
                                            <div class="col-sm-6"><div class="warga-detail-label">Status Ekonomi</div><div class="warga-detail-value">{{ $warga->status_ekonomi ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Pekerjaan</div><div class="warga-detail-value">{{ $warga->pekerjaan ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Penghasilan Bulanan</div><div class="warga-detail-value">Rp {{ number_format((int) ($warga->penghasilan_bulanan ?? 0), 0, ',', '.') }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Jumlah Tanggungan</div><div class="warga-detail-value">{{ $warga->jumlah_tanggungan ?? 0 }} orang</div></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="warga-detail-section bg-white">
                                        <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-house-check text-success me-2"></i>Kondisi Tempat Tinggal</h6>
                                        <div class="row g-3">
                                            <div class="col-sm-6"><div class="warga-detail-label">Kepemilikan Rumah</div><div class="warga-detail-value">{{ $warga->kepemilikan_rumah ?: '-' }}</div></div>
                                            <div class="col-sm-6"><div class="warga-detail-label">Kondisi Rumah</div><div class="warga-detail-value">{{ $warga->kondisi_rumah ?: '-' }}</div></div>
                                            <div class="col-12"><div class="warga-detail-label">Catatan DTKS</div><div class="warga-detail-value fw-normal">{{ $warga->catatan_dtks ?: 'Tidak ada catatan tambahan.' }}</div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            <form action="{{ route('admin.warga.approve', $warga->id_warga) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui data warga ini dan masukkan ke DTKS aktif?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Setujui Data</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTolak{{ $warga->id_warga }}" tabindex="-1" aria-labelledby="modalTolakLabel{{ $warga->id_warga }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('admin.warga.reject', $warga->id_warga) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="modalTolakLabel{{ $warga->id_warga }}">Tolak Data Warga</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="small">Tuliskan alasan penolakan untuk <strong>{{ $warga->nama_lengkap }}</strong>. Ketua RT/RW dapat memperbaiki dan mengirim ulang data.</p>
                                <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                <textarea name="alasan_penolakan" class="form-control" rows="4" maxlength="1000" required placeholder="Contoh: NIK tidak sesuai dengan dokumen pendukung."></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Simpan Penolakan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <div class="card-footer bg-white py-3">
            {{ $wargas->links() }}
        </div>
    </div>
@endsection

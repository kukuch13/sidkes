@extends('layouts.app')

@push('styles')
    <style>
        .home-hero {
            background:
                radial-gradient(circle at 88% 18%, rgba(255,255,255,.18), transparent 28%),
                linear-gradient(135deg, var(--sidkes-primary) 0%, #00695c 52%, #0f766e 100%);
            color: #fff;
            overflow: hidden;
            position: relative;
        }
        .home-hero::after {
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
            content: '';
            height: 360px;
            position: absolute;
            right: -120px;
            top: -170px;
            width: 360px;
        }
        .hero-kicker,
        .real-time-pill {
            align-items: center;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 999px;
            display: inline-flex;
            font-size: .78rem;
            font-weight: 700;
            gap: .45rem;
            letter-spacing: .06em;
            padding: .45rem .8rem;
            text-transform: uppercase;
        }
        .real-time-pill { background: #e8fff8; border: 0; color: #087f5b; letter-spacing: 0; text-transform: none; }
        .pulse-dot { background: currentColor; border-radius: 50%; box-shadow: 0 0 0 5px rgba(8,127,91,.12); height: 7px; width: 7px; }
        .home-hero h1 { font-size: clamp(2.1rem, 4vw, 4rem); letter-spacing: -.04em; line-height: 1.04; }
        .home-hero .lead { color: rgba(255,255,255,.82); max-width: 650px; }
        .hero-visual {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 1.5rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,.14);
            min-height: 300px;
            padding: 1.5rem;
            position: relative;
        }
        .hero-emblem {
            align-items: center;
            background: #fff;
            border-radius: 1.25rem;
            color: var(--sidkes-primary);
            display: flex;
            height: 116px;
            justify-content: center;
            margin: 0 auto 1rem;
            overflow: hidden;
            width: 116px;
        }
        .hero-emblem img { height: 100%; object-fit: contain; width: 100%; }
        .hero-emblem i { font-size: 3.5rem; }
        .digital-clock { font-size: clamp(1.8rem, 4vw, 2.7rem); font-variant-numeric: tabular-nums; letter-spacing: .08em; }
        .home-search { border: 0; border-radius: 1.1rem; box-shadow: 0 .75rem 2rem rgba(0,0,0,.12); }
        .home-search .input-group { background: #fff; border-radius: .7rem; padding: .35rem; }
        .home-search .form-control { border: 0; box-shadow: none; }
        .home-stat { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1rem rgba(16,24,40,.07); height: 100%; }
        .home-stat-icon { align-items: center; border-radius: .85rem; display: flex; font-size: 1.25rem; height: 42px; justify-content: center; width: 42px; }
        .infographic-card, .profile-card, .result-card { border: 0; border-radius: 1.1rem; box-shadow: 0 .4rem 1.4rem rgba(16,24,40,.07); }
        .program-row + .program-row { border-top: 1px solid #edf0f2; margin-top: 1rem; padding-top: 1rem; }
        .program-progress { background: #e9eef0; border-radius: 999px; height: 9px; overflow: hidden; }
        .program-progress .progress-bar {
            background: linear-gradient(90deg, var(--sidkes-primary), #26a69a);
            border-radius: inherit;
            width: 0;
        }
        .profile-seal { align-items: center; background: rgba(0,77,64,.08); border-radius: 1rem; color: var(--sidkes-primary); display: flex; font-size: 2rem; height: 64px; justify-content: center; width: 64px; }
        .home-carousel { border: 0; border-radius: 1.25rem; box-shadow: 0 .5rem 1.6rem rgba(16,24,40,.1); overflow: hidden; }
        .home-carousel .carousel-item { background: linear-gradient(135deg, var(--sidkes-primary), #0f766e); height: 360px; }
        .home-carousel img { height: 360px; object-fit: cover; width: 100%; }
        .home-carousel .carousel-item::after { background: linear-gradient(0deg, rgba(0,0,0,.62), transparent 65%); content: ''; inset: 0; pointer-events: none; position: absolute; }
        .home-carousel .carousel-caption { bottom: 2rem; left: 8%; right: 8%; text-align: left; z-index: 1; }
        .home-carousel-placeholder { align-items: center; background: linear-gradient(135deg, rgba(0,77,64,.96), #0f766e); color: #fff; display: flex; height: 280px; justify-content: center; text-align: center; }
        .visitor-card { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1rem rgba(16,24,40,.07); overflow: hidden; }
        .visitor-card .visitor-number { color: var(--sidkes-primary); font-size: clamp(1.5rem, 3vw, 2.2rem); font-weight: 800; line-height: 1; }
        .empty-state { color: #6c757d; }
        @media (max-width: 767.98px) {
            .home-hero { padding-bottom: 3rem !important; padding-top: 3rem !important; }
            .hero-visual { margin-top: 1rem; }
            .home-search .input-group { display: block; }
            .home-search .btn { border-radius: .5rem !important; margin-top: .5rem; width: 100%; }
        }
    </style>
@endpush

@section('content')
    @php
        $settings = $siteSettings ?? null;
        $stats = $stats ?? [];
        $programStats = collect($programStats ?? []);
        $villageName = $settings?->nama_desa ?? 'Kemurang Wetan';
        $applicationName = $settings?->nama_aplikasi ?? 'SIDKES';
        $subjudul = $settings?->subjudul ?? 'Sistem Informasi Data Terpadu Kesejahteraan Sosial';
        $deskripsiDesa = $settings?->deskripsi_desa ?: $subjudul . ' Desa ' . $villageName . '.';
        $visitorStats = $visitorStats ?? ['hariIni' => 0, 'total' => 0];
        $slides = collect($slides ?? []);
    @endphp

    <section class="home-hero py-5">
        <div class="container py-lg-4 position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="hero-kicker mb-3">
                        <i class="bi bi-shield-check"></i> Portal resmi desa
                    </span>
                    <h1 class="fw-bold mb-3">Transparansi bantuan sosial yang mudah dipantau.</h1>
                    <p class="lead mb-4">
                        {{ $subjudul }} {{ $villageName }} dalam satu portal yang informatif,
                        terukur, dan diperbarui mengikuti data pelayanan desa.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#cek-status" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-search me-2"></i> Cek status bantuan
                        </a>
                        <a href="{{ route('statistik') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-bar-chart-line me-2"></i> Lihat statistik
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-visual text-center">
                        <div class="hero-emblem">
                            @if($settings?->logo_path)
                                <img src="{{ asset($settings->logo_path) }}" alt="Logo {{ $villageName }}">
                            @else
                                <i class="bi {{ $settings->icon_class ?? 'bi-building' }}"></i>
                            @endif
                        </div>
                        <h3 class="h5 fw-bold mb-1">{{ $applicationName }} {{ strtoupper($villageName) }}</h3>
                        <p class="small mb-3 text-white-50">Pantau informasi kesejahteraan sosial desa.</p>
                        <div class="border-top border-white border-opacity-25 pt-3">
                            <div class="small text-white-50 mb-1">Waktu pelayanan desa · WIB (GMT+7)</div>
                            <div id="digitalClock" class="digital-clock fw-bold">00:00:00</div>
                            <div id="digitalDate" class="small text-white-50">Memuat tanggal...</div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="cek-status" class="row justify-content-center mt-5">
                <div class="col-xl-8 col-lg-10">
                    <div class="card home-search p-3 p-md-4 text-dark">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="home-stat-icon bg-success-subtle text-success"><i class="bi bi-person-vcard"></i></div>
                            <div>
                                <h2 class="h5 fw-bold mb-1">Cek status bantuan Anda</h2>
                                <p class="small text-muted mb-0">Masukkan NIK atau Nomor KK untuk melihat riwayat usulan.</p>
                            </div>
                        </div>
                        <form action="{{ route('home') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="nik" value="{{ $searchTerm ?? '' }}" inputmode="numeric" maxlength="16" placeholder="Masukkan NIK atau Nomor KK..." required>
                                <button class="btn btn-success bg-teal border-0 px-4" type="submit"><i class="bi bi-search me-1"></i> Cari Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container pt-5">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <span class="small fw-bold text-uppercase text-teal">Kabar dan informasi desa</span>
                <h2 class="h4 fw-bold mb-0 mt-1">Galeri Desa {{ $villageName }}</h2>
            </div>
            <span class="small text-muted"><i class="bi bi-images me-1"></i>Diperbarui oleh admin desa</span>
        </div>

        @if($slides->isNotEmpty())
            <div id="berandaCarousel" class="carousel slide home-carousel" data-bs-ride="carousel" data-bs-interval="5500">
                @if($slides->count() > 1)
                    <div class="carousel-indicators">
                        @foreach($slides as $slide)
                            <button type="button"
                                    data-bs-target="#berandaCarousel"
                                    data-bs-slide-to="{{ $loop->index }}"
                                    class="{{ $loop->first ? 'active' : '' }}"
                                    aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-label="Slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                @endif
                <div class="carousel-inner">
                    @foreach($slides as $slide)
                        <div class="carousel-item position-relative {{ $loop->first ? 'active' : '' }}">
                            <img src="{{ asset($slide->gambar_path) }}"
                                 alt="{{ $slide->judul ?: 'Foto Desa ' . $villageName }}">
                            @if($slide->judul || $slide->deskripsi)
                                <div class="carousel-caption">
                                    @if($slide->judul)
                                        <h3 class="h3 fw-bold">{{ $slide->judul }}</h3>
                                    @endif
                                    @if($slide->deskripsi)
                                        <p class="mb-0">{{ $slide->deskripsi }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if($slides->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#berandaCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#berandaCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button>
                @endif
            </div>
        @else
            <div class="card home-carousel-placeholder">
                <div class="p-4">
                    <i class="bi bi-images display-5 d-block mb-3"></i>
                    <h3 class="h5 fw-bold">Galeri desa segera hadir</h3>
                    <p class="mb-0 text-white-50">Admin Desa dapat menambahkan foto kegiatan dan informasi desa melalui menu Pengaturan.</p>
                </div>
            </div>
        @endif
    </section>

    @if(($searchTerm ?? '') !== '')
        <section class="container pt-4">
            <div class="card result-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-clipboard2-check text-teal me-2"></i>Hasil pengecekan bantuan</h2>
                        <span class="small text-muted">Pencarian: {{ $searchTerm }}</span>
                    </div>

                    @if($searchMessage)
                        <div class="alert alert-warning mb-0"><i class="bi bi-info-circle me-2"></i>{{ $searchMessage }}</div>
                    @elseif($searchResult)
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="small text-muted">Nama warga</div>
                                    <div class="fw-bold fs-5">{{ $searchResult->nama_lengkap }}</div>
                                    <div class="small text-muted mt-2">Wilayah: {{ $searchResult->alamat_rt ?: 'Belum diisi' }}</div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                @if(($searchResult->status_validasi ?? null) !== 'Disetujui')
                                    <div class="alert alert-info mb-0"><i class="bi bi-hourglass-split me-2"></i>Data warga masih dalam proses verifikasi administrasi desa.</div>
                                @elseif($statusHistory->isEmpty())
                                    <div class="alert alert-secondary mb-0"><i class="bi bi-inbox me-2"></i>Belum ada riwayat usulan bantuan.</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead><tr><th>Program</th><th>Tanggal &amp; Waktu</th><th>Status</th></tr></thead>
                                            <tbody>
                                                @foreach($statusHistory as $history)
                                                    @php
                                                        $statusClass = match($history->status) {
                                                            'Disetujui' => 'success',
                                                            'Ditolak' => 'danger',
                                                            default => 'warning',
                                                        };
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $history->bantuan?->nama_program ?? 'Program bantuan' }}</td>
                                                        <td class="text-nowrap">
                                                            <div>{{ optional($history->tanggal_usulan)->format('d-m-Y') ?? '-' }}</div>
                                                            <div class="small text-muted">
                                                                Diajukan {{ $history->created_at?->format('d-m-Y H:i') ?? '-' }} WIB
                                                            </div>
                                                        </td>
                                                        <td><span class="badge text-bg-{{ $statusClass }}">{{ $history->status }}</span></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="container py-5">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card home-stat p-3">
                    <div class="home-stat-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-people"></i></div>
                    <div class="small text-muted">Total warga terdata</div>
                    <div class="h3 fw-bold mb-0">{{ number_format($stats['totalWarga'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card home-stat p-3">
                    <div class="home-stat-icon bg-success-subtle text-success mb-3"><i class="bi bi-hand-thumbs-up"></i></div>
                    <div class="small text-muted">Penerima aktif</div>
                    <div class="h3 fw-bold mb-0">{{ number_format($stats['penerimaAktif'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card home-stat p-3">
                    <div class="home-stat-icon bg-warning-subtle text-warning mb-3"><i class="bi bi-hourglass-split"></i></div>
                    <div class="small text-muted">Usulan menunggu</div>
                    <div class="h3 fw-bold mb-0">{{ number_format($stats['pendingUsulan'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card home-stat p-3">
                    <div class="home-stat-icon bg-info-subtle text-info mb-3"><i class="bi bi-box-seam"></i></div>
                    <div class="small text-muted">Program aktif</div>
                    <div class="h3 fw-bold mb-0">{{ number_format($stats['programAktif'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card visitor-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="home-stat-icon bg-primary-subtle text-primary"><i class="bi bi-person-walking"></i></div>
                        <div>
                            <div class="small text-muted">Pengunjung hari ini</div>
                            <div class="visitor-number">{{ number_format($visitorStats['hariIni'] ?? 0, 0, ',', '.') }}</div>
                            <div class="small text-muted">Dihitung satu kali per sesi per hari</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card visitor-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="home-stat-icon bg-success-subtle text-success"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <div class="small text-muted">Total pengunjung website</div>
                            <div class="visitor-number">{{ number_format($visitorStats['total'] ?? 0, 0, ',', '.') }}</div>
                            <div class="small text-muted">Akumulasi kunjungan sejak fitur diaktifkan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card infographic-card h-100">
                    <div class="card-header bg-white border-0 p-4 pb-2 d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="h5 fw-bold mb-1"><i class="bi bi-bar-chart-steps text-teal me-2"></i>Infografis bantuan</h2>
                            <p class="small text-muted mb-0">Kuota dan penyaluran berdasarkan program.</p>
                        </div>
                        <span class="real-time-pill"><span class="pulse-dot"></span> Real-time</span>
                    </div>
                    <div class="card-body p-4 pt-3">
                        @forelse($programStats as $program)
                            <div class="program-row">
                                <div class="d-flex justify-content-between gap-3 mb-2">
                                    <div>
                                        <div class="fw-semibold">{{ $program['label'] }}</div>
                                        <div class="small text-muted">{{ $program['status'] }}</div>
                                    </div>
                                    <div class="text-end">
                                        <strong>{{ number_format($program['value'], 0, ',', '.') }}</strong>
                                        <span class="small text-muted">/ {{ number_format($program['quota'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="program-progress">
                                    <div class="progress-bar"
                                         data-progress="{{ $program['progress'] }}"
                                         role="progressbar"
                                         aria-label="Persentase kuota tersalurkan"
                                         aria-valuenow="{{ $program['progress'] }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"></div>
                                </div>
                                <div class="small text-muted mt-1">{{ $program['progress'] }}% kuota tersalurkan</div>
                            </div>
                        @empty
                            <div class="empty-state text-center py-4"><i class="bi bi-box2-heart fs-1 d-block mb-2"></i>Belum ada program bantuan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card profile-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="profile-seal"><i class="bi bi-building"></i></div>
                            <div>
                                <div class="small text-muted">Profil singkat</div>
                                <h2 class="h5 fw-bold mb-0">Desa {{ $villageName }}</h2>
                            </div>
                        </div>
                        <p class="text-muted">{{ $deskripsiDesa }}</p>
                        <div class="d-flex align-items-center gap-2 border-top pt-3 mt-4">
                            <i class="bi bi-geo-alt text-teal"></i>
                            <span>{{ $settings?->alamat_desa ?: (($settings?->kecamatan ?? 'Tanjung') . ', ' . ($settings?->kabupaten ?? 'Brebes')) }}</span>
                        </div>
                        @if($settings?->jam_pelayanan)
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-clock text-teal"></i>
                                <span>{{ $settings->jam_pelayanan }}</span>
                            </div>
                        @endif
                        @if($settings?->telepon_desa)
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-telephone text-teal"></i>
                                <span>{{ $settings->telepon_desa }}</span>
                            </div>
                        @endif
                        @if($settings?->email_desa)
                            <div class="d-flex align-items-center gap-2 mt-2 text-break">
                                <i class="bi bi-envelope text-teal"></i>
                                <span>{{ $settings->email_desa }}</span>
                            </div>
                        @endif
                        @if($settings?->nama_kepala_desa)
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <i class="bi bi-person-badge text-teal"></i>
                                <span>Kepala Desa: {{ $settings->nama_kepala_desa }}</span>
                            </div>
                        @endif
                        <a href="{{ route('statistik') }}" class="btn btn-outline-success mt-4"><i class="bi bi-arrow-right me-1"></i> Buka statistik lengkap</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const clock = document.getElementById('digitalClock');
            const date = document.getElementById('digitalDate');

            const updateClock = () => {
                const now = new Date();
                if (clock) {
                    clock.textContent = now.toLocaleTimeString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit', minute: '2-digit', second: '2-digit'
                    });
                }
                if (date) {
                    date.textContent = now.toLocaleDateString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'
                    });
                }
            };

            updateClock();
            setInterval(updateClock, 1000);

            document.querySelectorAll('.program-progress .progress-bar[data-progress]').forEach((bar) => {
                const rawProgress = Number.parseFloat(bar.dataset.progress ?? '0');
                const progress = Number.isFinite(rawProgress)
                    ? Math.min(100, Math.max(0, rawProgress))
                    : 0;

                bar.style.width = `${progress}%`;
            });
        })();
    </script>
@endpush

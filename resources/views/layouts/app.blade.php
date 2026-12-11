<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $settings = $siteSettings ?? null;
        $primaryColor = trim((string) ($settings?->warna_utama ?? ''));

        // Only allow a complete hexadecimal color in the CSS variable. An
        // old/invalid value would invalidate every rule that uses it and can
        // make the footer look blank because its text is still white.
        if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $primaryColor)) {
            $primaryColor = '#004D40';
        }

        // Keep the public footer readable even when the administrator picks
        // a very light primary color for the rest of the website.
        $primaryRgb = [
            hexdec(substr($primaryColor, 1, 2)),
            hexdec(substr($primaryColor, 3, 2)),
            hexdec(substr($primaryColor, 5, 2)),
        ];
        $primaryBrightness = (0.299 * $primaryRgb[0])
            + (0.587 * $primaryRgb[1])
            + (0.114 * $primaryRgb[2]);
        $footerColor = $primaryBrightness > 175 ? '#00695C' : $primaryColor;
    @endphp
    @if($settings?->favicon_path)
        <link rel="icon"
              href="{{ asset($settings->favicon_path) }}">
    @endif
    <title>
        {{ $title ?? (($settings->nama_aplikasi ?? 'SIDKES') . ' | Desa') }}
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --sidkes-primary: {{ $primaryColor }};
            --sidkes-footer: {{ $footerColor }};
        }
        .text-teal { color: var(--sidkes-primary); }
        .bg-teal { background-color: var(--sidkes-primary); }
        .hero-section { background-color: var(--sidkes-primary); color: white; padding: 80px 0; text-align: center; }
        .public-navbar .navbar-brand { letter-spacing: .01em; }
        .public-navbar .nav-link {
            color: #495057;
            font-weight: 500;
            position: relative;
            transition: color .2s ease, transform .2s ease;
        }
        .public-navbar .nav-link::after {
            background: var(--sidkes-primary);
            border-radius: 999px;
            bottom: 2px;
            content: '';
            height: 3px;
            left: 12px;
            position: absolute;
            right: 12px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .2s ease;
        }
        .public-navbar .nav-link:hover,
        .public-navbar .nav-link.active {
            color: var(--sidkes-primary);
        }
        .public-navbar .nav-link:hover { transform: translateY(-1px); }
        .public-navbar .nav-link:hover::after,
        .public-navbar .nav-link.active::after { transform: scaleX(1); }
        .public-navbar .nav-link.active { font-weight: 700; }
        .public-navbar .nav-link.active::before {
            background: var(--sidkes-primary);
            border-radius: 50%;
            content: '';
            height: 6px;
            position: absolute;
            right: 4px;
            top: 7px;
            width: 6px;
        }
        .public-navbar .btn-outline-success {
            border-color: var(--sidkes-primary);
            color: var(--sidkes-primary);
        }
        .public-navbar .btn-outline-success:hover {
            background: var(--sidkes-primary);
            border-color: var(--sidkes-primary);
            color: #fff;
        }
        .public-navbar .btn-outline-success.active {
            background: var(--sidkes-primary);
            border-color: var(--sidkes-primary);
            color: #fff;
            font-weight: 700;
        }
        .public-footer {
            background-color: #102a27;
            background: linear-gradient(135deg, #102a27 0%, var(--sidkes-footer) 100%);
            color: #fff;
        }
        .public-footer .footer-heading {
            color: #fff;
            font-size: .82rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .public-footer .footer-brand-mark {
            align-items: center;
            background: #fff;
            border-radius: .9rem;
            display: flex;
            height: 58px;
            justify-content: center;
            overflow: hidden;
            width: 58px;
        }
        .public-footer .footer-brand-mark img {
            height: 100%;
            object-fit: contain;
            width: 100%;
        }
        .public-footer .footer-link {
            color: rgba(255,255,255,.8);
            text-decoration: none;
            transition: color .2s ease, transform .2s ease;
        }
        .public-footer .footer-link:hover {
            color: #fff;
            transform: translateX(2px);
        }
        .public-footer .footer-social-link {
            align-items: center;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: .75rem;
            color: #fff;
            display: inline-flex;
            font-size: 1.2rem;
            height: 42px;
            justify-content: center;
            text-decoration: none;
            transition: background-color .2s ease, transform .2s ease;
            width: 42px;
        }
        .public-footer .footer-social-link:hover {
            background: rgba(255,255,255,.16);
            color: #fff;
            transform: translateY(-2px);
        }
        .public-footer .footer-map {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 1rem;
            min-height: 210px;
            overflow: hidden;
        }
        .public-footer .footer-map iframe {
            border: 0;
            display: block;
            height: 210px;
            width: 100%;
        }
        .public-footer .footer-map-placeholder {
            align-items: center;
            color: rgba(255,255,255,.78);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 210px;
            padding: 1.5rem;
            text-align: center;
        }
        .public-footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.2);
            color: rgba(255,255,255,.78);
        }
        @media (max-width: 991.98px) {
            .public-navbar .nav-link::after { left: 0; right: auto; width: 44px; }
            .public-navbar .nav-link.active::before { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    @php($homeActive = request()->routeIs('home'))
    @php($statisticsActive = request()->routeIs('statistik*'))
    @php($loginActive = request()->routeIs('login'))
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top public-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold text-teal d-flex align-items-center" href="{{ route('home') }}">
                @if($settings?->logo_path)
                    <img src="{{ asset($settings->logo_path) }}"
                         alt="Logo {{ $settings->nama_desa ?? 'Desa' }}"
                         width="40"
                         height="40"
                         class="me-2 rounded object-fit-contain">
                @else
                    <i class="bi {{ $settings->icon_class ?? 'bi-building' }} fs-4 me-2"></i>
                @endif
                <span class="d-flex flex-column lh-sm">
                    <span>{{ $settings->nama_aplikasi ?? 'SIDKES' }}</span>
                    <small class="text-muted fw-semibold">
                        {{ strtoupper($settings->nama_desa ?? 'Kemurang Wetan') }}
                    </small>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ $homeActive ? 'active' : '' }}"
                           href="{{ route('home') }}"
                           @if($homeActive) aria-current="page" @endif>
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ $statisticsActive ? 'active' : '' }}"
                           href="{{ route('statistik') }}"
                           @if($statisticsActive) aria-current="page" @endif>
                            <i class="bi bi-bar-chart-line me-1"></i> Statistik
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-success ms-lg-3 mt-2 mt-lg-0 {{ $loginActive ? 'active' : '' }}"
                           href="{{ route('login') }}"
                           @if($loginActive) aria-current="page" @endif>
                            Masuk Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="public-footer text-white mt-auto">
        <div class="container">
            <div class="row g-4 py-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="footer-brand-mark">
                            @if($settings?->logo_path)
                                <img src="{{ asset($settings->logo_path) }}"
                                     alt="Logo {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}">
                            @else
                                <i class="bi {{ $settings?->icon_class ?? 'bi-building' }} fs-2 text-teal"></i>
                            @endif
                        </div>
                        <div>
                            <div class="fw-bold fs-5">{{ $settings?->nama_aplikasi ?? 'SIDKES' }}</div>
                            <div class="small text-white-50">Desa {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}</div>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-4">
                        {{ $settings?->deskripsi_desa ?: ($settings?->subjudul ?? 'Sistem Informasi Data Terpadu Kesejahteraan Sosial') }}
                    </p>
                    <div class="footer-heading mb-2">Sosial Media &amp; Kontak</div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if($settings?->instagram_url)
                            <a class="footer-social-link"
                               href="{{ $settings->instagram_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Instagram {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}"
                               title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                        @endif
                        @if($settings?->facebook_url)
                            <a class="footer-social-link"
                               href="{{ $settings->facebook_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Facebook {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}"
                               title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif
                        @if($settings?->email_desa)
                            <a class="footer-social-link"
                               href="mailto:{{ $settings->email_desa }}"
                               aria-label="Email {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}"
                               title="Email">
                                <i class="bi bi-envelope"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="footer-heading mb-3">Kontak Kantor Desa</div>
                    <div class="small text-white-50">
                        <div class="d-flex gap-2 mb-3">
                            <i class="bi bi-geo-alt-fill text-white"></i>
                            <span>{{ $settings?->alamat_desa ?: (($settings?->kecamatan ?? 'Tanjung') . ', ' . ($settings?->kabupaten ?? 'Brebes')) }}</span>
                        </div>
                        @if($settings?->telepon_desa)
                            <div class="d-flex gap-2 mb-3">
                                <i class="bi bi-telephone-fill text-white"></i>
                                <a class="footer-link" href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $settings->telepon_desa) }}">{{ $settings->telepon_desa }}</a>
                            </div>
                        @endif
                        @if($settings?->email_desa)
                            <div class="d-flex gap-2 mb-3 text-break">
                                <i class="bi bi-envelope-fill text-white"></i>
                                <a class="footer-link" href="mailto:{{ $settings->email_desa }}">{{ $settings->email_desa }}</a>
                            </div>
                        @endif
                        @if($settings?->jam_pelayanan)
                            <div class="d-flex gap-2">
                                <i class="bi bi-clock-fill text-white"></i>
                                <span>{{ $settings->jam_pelayanan }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 col-lg-5">
                    @php($mapsEmbedUrl = $settings?->mapsEmbedUrl())
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div class="footer-heading mb-0">Lokasi Kantor Desa</div>
                        @if($settings?->mapsLinkUrl())
                            <a class="footer-link small" href="{{ $settings->mapsLinkUrl() }}" target="_blank" rel="noopener noreferrer">
                                Buka Maps <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        @endif
                    </div>
                    <div class="footer-map">
                        @if($mapsEmbedUrl)
                            <iframe src="{{ $mapsEmbedUrl }}"
                                    title="Peta lokasi Kantor Desa {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                        @elseif($settings?->mapsLinkUrl())
                            <div class="footer-map-placeholder">
                                <i class="bi bi-map display-5 mb-2"></i>
                                <div class="small">Tautan lokasi sudah tersedia.</div>
                                <a class="btn btn-light btn-sm mt-2" href="{{ $settings->mapsLinkUrl() }}" target="_blank" rel="noopener noreferrer">
                                    Buka lokasi di Google Maps
                                </a>
                                <div class="small text-white-50 mt-2">
                                    Untuk menampilkan peta di sini, simpan URL dari menu “Sematkan peta”.
                                </div>
                            </div>
                        @else
                            <div class="footer-map-placeholder">
                                <i class="bi bi-map display-5 mb-2"></i>
                                <div class="small">Lokasi kantor desa belum diatur.</div>
                                <div class="small text-white-50">Admin Desa dapat mengisinya melalui menu Pengaturan.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="footer-bottom py-3 text-center">
                <small>
                    &copy; {{ date('Y') }} {{ $settings?->nama_aplikasi ?? 'SIDKES' }}
                    - Desa {{ $settings?->nama_desa ?? 'Kemurang Wetan' }}. Hak Cipta Dilindungi.
                </small>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    @php($settings = $siteSettings ?? null)
    @php($user = Auth::user())
    @php($displayName = $user?->nama_tampilan ?? 'Ketua Wilayah')
    <title>{{ $settings->nama_aplikasi ?? 'SIDKES' }} | @yield('page_title', 'Dashboard')</title>
    @if($settings?->favicon_path)
        <link rel="icon" href="{{ asset($settings->favicon_path) }}">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --sidkes-primary: {{ $settings->warna_utama ?? '#004D40' }}; }
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; overflow-x: hidden; }
        .text-teal { color: var(--sidkes-primary); }
        .bg-teal { background-color: var(--sidkes-primary); }
        .sidkes-shell { min-height: 100vh; align-items: stretch; }
        .sidebar { min-height: 100vh; background-color: #2c3136; color: white; }
        .sidkes-sidebar { flex: 0 0 260px; height: 100vh; position: sticky; top: 0; align-self: flex-start; overflow-y: auto; overflow-x: hidden; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 15px; display: block; font-size: 0.95rem; }
        .sidebar a:hover, .sidebar a.active { background-color: var(--sidkes-primary); color: white; border-radius: 6px; }
        .sidebar-logout { color: #dc3545; background: transparent; border: 0; padding: 12px 15px; display: block; width: 100%; text-align: left; font-size: 0.95rem; }
        .sidebar-logout:hover { background-color: rgba(220, 53, 69, .16); color: #ff6b7a; border-radius: 6px; }
        .sidebar .nav-title { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; color: #6c757d; margin-top: 20px; margin-bottom: 10px; padding-left: 15px; }
        .brand-logo { height: 52px; max-width: 68px; object-fit: contain; }
        .sidebar-nav { flex: 1 1 auto; min-height: 0; }
        .sidkes-main { min-width: 0; min-height: 100vh; }
        .dropdown-toggle::after { display: none; }
    </style>
</head>
<body>
    <div class="d-flex sidkes-shell">
        <aside class="sidebar sidkes-sidebar d-flex flex-column p-3 shadow" style="width: 260px;">
            <div class="text-center mb-4 mt-2">
                @if($settings?->logo_path)
                    <img src="{{ asset($settings->logo_path) }}" class="brand-logo mb-2" alt="Logo {{ $settings->nama_desa ?? 'Desa' }}">
                @else
                    <i class="bi {{ $settings->icon_class ?? 'bi-building' }} fs-1 text-white d-block mb-1"></i>
                @endif
                <h4 class="fw-bold text-white mb-1">{{ $settings->nama_aplikasi ?? 'SIDKES' }}</h4>
                <small class="text-light opacity-75">@yield('role_name', 'Ketua RT / RW')</small>
                @if($user?->pengurus)
                    <small class="text-info d-block mt-1">{{ $user->pengurus->kode_wilayah }}</small>
                @endif
            </div>
            <hr class="border-secondary mb-4">

            <div class="sidebar-nav d-flex flex-column">
                <div>
                    @hasSection('sidebar_menu')
                        @yield('sidebar_menu')
                    @else
                        @if($user?->role === 'rt')
                            <a href="{{ route('dashboard.rt') }}" class="{{ request()->routeIs('dashboard.rt') ? 'active' : '' }} mb-2"><i class="bi bi-speedometer2 me-2"></i> Beranda RT</a>
                            <a href="{{ route('dashboard.warga') }}" class="{{ request()->routeIs('dashboard.warga*') ? 'active' : '' }} mb-2"><i class="bi bi-people me-2"></i> Input Warga DTKS</a>
                        @elseif($user?->role === 'rw')
                            <a href="{{ route('dashboard.rw') }}" class="{{ request()->routeIs('dashboard.rw') ? 'active' : '' }} mb-2"><i class="bi bi-speedometer2 me-2"></i> Beranda RW</a>
                            <a href="{{ route('dashboard.warga') }}" class="{{ request()->routeIs('dashboard.warga*') ? 'active' : '' }} mb-2"><i class="bi bi-people me-2"></i> Input Warga DTKS</a>
                        @endif
                    @endif
                </div>
                <div class="mt-auto mb-3">
                    <hr class="border-secondary">
                    <a href="{{ route('profile') }}" class="mb-2 {{ request()->routeIs('profile') ? 'active' : '' }}"><i class="bi bi-person-circle me-2"></i> Profil Saya</a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="sidebar-logout">
                            <i class="bi bi-box-arrow-left me-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="sidkes-main flex-grow-1 d-flex flex-column">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 px-4 py-3">
                <span class="navbar-brand mb-0 h5 fw-bold text-dark">@yield('page_title')</span>
                <div class="ms-auto d-flex align-items-center">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 fw-bold text-dark small">{{ $displayName }}</span>
                            @if($user?->foto_path)
                                <img src="{{ asset($user->foto_path) }}" alt="Foto profil" class="rounded-circle shadow-sm" width="38" height="38" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background={{ ltrim($settings->warna_utama ?? '004D40', '#') }}&color=fff&bold=true" alt="Avatar" class="rounded-circle shadow-sm" width="38" height="38">
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li><h6 class="dropdown-header">Akun Saya</h6></li>
                            <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="bi bi-person me-2 text-muted"></i> Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-bold">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-4 flex-grow-1 dashboard-content">
                @yield('content')
            </div>

            <footer class="bg-white py-3 mt-4 border-top shadow-sm">
                <div class="container-fluid text-center">
                    <small class="text-muted fw-semibold">
                        &copy; {{ date('Y') }} {{ $settings->nama_aplikasi ?? 'SIDKES' }}
                        - Pemerintah Desa {{ $settings->nama_desa ?? 'Kemurang Wetan' }}.
                        Hak Cipta Dilindungi.
                    </small>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

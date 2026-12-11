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
    @php($displayName = $user?->nama_tampilan ?? 'Administrator Desa')
    @if($settings?->favicon_path)
        <link rel="icon"
              href="{{ asset($settings->favicon_path) }}">
    @endif
    <title>
        {{ $settings->nama_aplikasi ?? 'SIDKES' }}
        | @yield('page_title', 'Dashboard')
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --sidkes-primary: {{ $settings->warna_utama ?? '#004D40' }};
        }

        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; overflow-x: hidden; }
        .text-teal { color: var(--sidkes-primary); }
        .bg-teal { background-color: var(--sidkes-primary); }
        .sidkes-shell { min-height: 100vh; align-items: stretch; }
        .sidebar { min-height: 100vh; background-color: #2c3136; color: white; transition: all 0.3s; }
        .sidkes-sidebar { flex: 0 0 260px; height: 100vh; position: sticky; top: 0; align-self: flex-start; overflow-y: auto; overflow-x: hidden; }
        .sidkes-main { min-width: 0; min-height: 100vh; }
        .sidebar a { color: #adb5bd; text-decoration: none; padding: 12px 15px; display: block; font-size: 0.95rem; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background-color: var(--sidkes-primary); color: white; border-radius: 6px; }
        .brand-logo { height: 42px; max-width: 52px; object-fit: contain; }
        .dropdown-toggle::after { display: none; } /* Hide default dropdown arrow for cleaner look */
    </style>
</head>
<body data-pending-url="{{ route('admin.validasi.count') }}"
      data-pending-warga-url="{{ route('admin.warga.validation.count') }}">
    <div class="d-flex sidkes-shell">
        <!-- Sidebar -->
        <aside class="sidebar sidkes-sidebar d-flex flex-column p-3 shadow" style="width: 260px;">
            <div class="text-center mb-4 mt-2">
                @if($settings?->logo_path)
                    <img src="{{ asset($settings->logo_path) }}"
                         class="brand-logo mb-2"
                         alt="Logo {{ $settings->nama_desa ?? 'Desa' }}">
                @else
                    <i class="bi {{ $settings->icon_class ?? 'bi-building' }} fs-1 text-white d-block mb-1"></i>
                @endif
                <h4 class="fw-bold text-white mb-1">
                    {{ $settings->nama_aplikasi ?? 'SIDKES' }}
                </h4>
                <small class="text-light opacity-75">
                    Administrator {{ $settings->nama_desa ?? 'Desa' }}
                </small>
            </div>
            <hr class="border-secondary mb-4">
            
            <div class="d-flex flex-column">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-3"></i> Dashboard</a>
                <a href="{{ route('admin.warga') }}" class="{{ request()->routeIs('admin.warga') ? 'active' : '' }}"><i class="bi bi-people me-3"></i> Data Warga (DTKS)</a>
                <a href="{{ route('admin.warga.validation') }}" class="{{ request()->routeIs('admin.warga.validation') ? 'active' : '' }}"><i class="bi bi-person-check me-3"></i> Validasi Warga DTKS <span data-pending-warga-badge class="badge bg-danger float-end rounded-pill {{ ($pendingWargaCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingWargaCount ?? 0 }}</span></a>
                <a href="{{ route('admin.pengurus-wilayah') }}" class="{{ request()->routeIs('admin.pengurus-wilayah*') ? 'active' : '' }}"><i class="bi bi-person-badge me-3"></i> Ketua RT / RW</a>
                <a href="{{ route('admin.program') }}" class="{{ request()->routeIs('admin.program') ? 'active' : '' }}"><i class="bi bi-box-seam me-3"></i> Program Bantuan</a>
                <a href="{{ route('admin.validasi') }}" class="{{ request()->routeIs('admin.validasi') ? 'active' : '' }}"><i class="bi bi-check2-square me-3"></i> Validasi Usulan <span id="pending-count-badge" data-pending-badge class="badge bg-danger float-end rounded-pill {{ ($pendingCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingCount ?? 0 }}</span></a>
                <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}"><i class="bi bi-printer me-3"></i> Cetak Laporan</a>
                <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}"><i class="bi bi-gear me-3"></i> Pengaturan</a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="sidkes-main flex-grow-1 d-flex flex-column">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 px-4 py-3">
                <span class="navbar-brand mb-0 h5 fw-bold text-dark">@yield('page_title')</span>
                
                <div class="ms-auto d-flex align-items-center">
                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 fw-bold text-dark small">{{ $displayName }}</span>
                            @if($user?->foto_path)
                                <img src="{{ asset($user->foto_path) }}" alt="Foto profil" class="rounded-circle shadow-sm" width="38" height="38" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background={{ ltrim($settings->warna_utama ?? '004D40', '#') }}&color=fff&bold=true" alt="Avatar" class="rounded-circle shadow-sm" width="38" height="38">
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="dropdownUser">
                            <li><h6 class="dropdown-header">Akun Saya</h6></li>
                            <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="bi bi-person me-2 text-muted"></i> Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-bold">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="container-fluid px-4 flex-grow-1">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-white py-3 mt-4 border-top shadow-sm">
                <div class="container-fluid text-center">
                    <small class="text-muted fw-semibold">
                        &copy; {{ date('Y') }}
                        {{ $settings->nama_aplikasi ?? 'SIDKES' }}
                        - Pemerintah Desa {{ $settings->nama_desa ?? 'Kemurang Wetan' }}.
                        Hak Cipta Dilindungi.
                    </small>
                </div>
            </footer>
        </div>
    </div>

    <div id="sidkes-pending-toast"
         class="alert alert-warning shadow position-fixed top-0 end-0 m-3 d-none"
         style="z-index: 1080;"
         role="alert">
        <i class="bi bi-bell-fill me-2"></i>
        <span id="sidkes-pending-toast-text"></span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });

        (() => {
            const pendingUrl = document.body.dataset.pendingUrl || '';
            let lastPendingCount = null;
            let toastTimer = null;

            const refreshPendingCount = async () => {
                try {
                    const response = await fetch(pendingUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store'
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    const count = Number(data.count || 0);

                    document
                        .querySelectorAll('[data-pending-badge]')
                        .forEach((element) => {
                            element.textContent = count;
                            element.classList.toggle('d-none', count === 0);
                        });

                    document
                        .querySelectorAll('[data-pending-count]')
                        .forEach((element) => {
                            element.textContent = count;
                        });

                    if (
                        lastPendingCount !== null
                        && count > lastPendingCount
                    ) {
                        const toast = document.getElementById(
                            'sidkes-pending-toast'
                        );
                        const toastText = document.getElementById(
                            'sidkes-pending-toast-text'
                        );

                        if (toast && toastText) {
                            toastText.textContent =
                                'Ada ' + (count - lastPendingCount)
                                + ' usulan baru yang perlu divalidasi.';
                            toast.classList.remove('d-none');

                            clearTimeout(toastTimer);
                            toastTimer = setTimeout(() => {
                                toast.classList.add('d-none');
                            }, 7000);
                        }
                    }

                    lastPendingCount = count;
                } catch (error) {
                    // Polling bersifat tambahan; halaman tetap berjalan jika endpoint gagal.
                }
            };

            refreshPendingCount();
            setInterval(refreshPendingCount, 15000);

            const pendingWargaUrl = document.body.dataset.pendingWargaUrl || '';

            const refreshPendingWargaCount = async () => {
                try {
                    const response = await fetch(pendingWargaUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store'
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    const count = Number(data.count || 0);

                    document
                        .querySelectorAll('[data-pending-warga-badge]')
                        .forEach((element) => {
                            element.textContent = count;
                            element.classList.toggle('d-none', count === 0);
                        });
                } catch (error) {
                    // Badge realtime bersifat tambahan; halaman tetap berjalan jika gagal.
                }
            };

            refreshPendingWargaCount();
            setInterval(refreshPendingWargaCount, 15000);
        })();
    </script>
    @stack('scripts')
</body>
</html>

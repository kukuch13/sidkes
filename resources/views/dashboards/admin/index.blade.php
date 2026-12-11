@extends('layouts.admin')

@section('page_title', 'Dashboard Utama')

@section('content')
    @php
        $dashboardInitialData = $chartData ?? [];
    @endphp

    <div id="dashboard-config"
         data-dashboard-url="{{ route('admin.dashboard.data') }}"
         data-initial-data="{{ base64_encode(json_encode($dashboardInitialData)) }}"
         hidden></div>

    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100"
                 style="background-color: #0d47a1;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">
                        Total Warga DTKS
                    </h6>
                    <h2 id="stat-total-warga"
                        class="mb-0 fw-bold">
                        {{ number_format($stats['totalWarga'] ?? 0) }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100"
                 style="background-color: #2e7d32;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">
                        Penerima Aktif
                    </h6>
                    <h2 id="stat-penerima-aktif"
                        class="mb-0 fw-bold">
                        {{ number_format($stats['penerimaAktif'] ?? 0) }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-dark shadow-sm border-0 h-100"
                 style="background-color: #ffb300;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">
                        Menunggu Validasi
                    </h6>
                    <h2 id="stat-pending-usulan"
                        class="mb-0 fw-bold">
                        {{ number_format($stats['pendingUsulan'] ?? 0) }}
                        Usulan
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100"
                 style="background-color: #00acc1;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">
                        Program Aktif
                    </h6>
                    <h2 id="stat-program-aktif"
                        class="mb-0 fw-bold">
                        {{ number_format($stats['programAktif'] ?? 0) }}
                        Program
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-person-walking fs-4"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Pengunjung hari ini</div>
                        <h3 id="stat-pengunjung-hari-ini" class="mb-0 fw-bold text-primary">
                            {{ number_format($visitorStats['hariIni'] ?? 0) }}
                        </h3>
                        <div class="small text-muted">Satu hitungan per sesi per hari</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Total pengunjung website</div>
                        <h3 id="stat-total-pengunjung" class="mb-0 fw-bold text-success">
                            {{ number_format($visitorStats['total'] ?? 0) }}
                        </h3>
                        <div class="small text-muted">Akumulasi sejak fitur diaktifkan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-bold py-3
                    d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-bar-chart-line me-2 text-teal"></i>
                Statistik Warga dan Penerima Bantuan per Wilayah (RT/RW)
            </span>
            <small id="dashboard-updated"
                   class="text-muted fw-normal">
                Data diperbarui otomatis
            </small>
        </div>

        <div class="card-body">
            <div style="height: 360px;">
                <canvas id="distributionChart"
                        aria-label="Grafik data warga dan penerima bantuan"
                        role="img"></canvas>
            </div>

            <div id="chart-empty"
                 class="text-center text-muted py-5 d-none">
                <i class="bi bi-bar-chart display-5 d-block mb-2"></i>
                Belum ada data wilayah untuk ditampilkan.
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            const dashboardConfig = document.getElementById('dashboard-config');
            const dashboardUrl = dashboardConfig?.dataset.dashboardUrl || '';
            let initialData = {};

            try {
                initialData = JSON.parse(
                    atob(dashboardConfig?.dataset.initialData || 'e30=')
                );
            } catch (error) {
                initialData = {};
            }

            let distributionChart = null;

            const formatNumber = (value) => {
                return new Intl.NumberFormat('id-ID').format(
                    Number(value || 0)
                );
            };

            const updateStats = (stats) => {
                document.getElementById('stat-total-warga')
                    .textContent = formatNumber(stats.totalWarga);

                document.getElementById('stat-penerima-aktif')
                    .textContent = formatNumber(stats.penerimaAktif);

                document.getElementById('stat-pending-usulan')
                    .textContent = formatNumber(stats.pendingUsulan)
                    + ' Usulan';

                document.getElementById('stat-program-aktif')
                    .textContent = formatNumber(stats.programAktif)
                    + ' Program';

                const visitorStats = stats.visitorStats || {};
                document.getElementById('stat-pengunjung-hari-ini')
                    .textContent = formatNumber(visitorStats.hariIni);

                document.getElementById('stat-total-pengunjung')
                    .textContent = formatNumber(visitorStats.total);
            };

            const renderChart = (chartData) => {
                const canvas = document.getElementById(
                    'distributionChart'
                );
                const emptyState = document.getElementById(
                    'chart-empty'
                );
                const labels = chartData?.labels || [];
                const datasets = chartData?.datasets || [];

                if (
                    typeof window.Chart === 'undefined'
                    || labels.length === 0
                ) {
                    canvas.classList.add('d-none');
                    emptyState.classList.remove('d-none');
                    return;
                }

                canvas.classList.remove('d-none');
                emptyState.classList.add('d-none');

                if (distributionChart) {
                    distributionChart.destroy();
                }

                distributionChart = new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: datasets.map((dataset) => ({
                            ...dataset,
                            borderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            tension: 0.3
                        }))
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: (context) => {
                                        return context.dataset.label
                                            + ': '
                                            + formatNumber(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            };

            const refreshDashboard = async () => {
                try {
                    const response = await fetch(dashboardUrl, {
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
                    updateStats({
                        ...(data.stats || {}),
                        visitorStats: data.visitorStats || {}
                    });
                    renderChart(data.chartData || {});

                    const updated = document.getElementById(
                        'dashboard-updated'
                    );

                    if (updated && data.updatedAt) {
                        updated.textContent =
                            'Diperbarui '
                            + new Date(data.updatedAt)
                                .toLocaleTimeString('id-ID', {
                                    timeZone: 'Asia/Jakarta'
                                })
                            + ' WIB';
                    }
                } catch (error) {
                    // Data awal tetap ditampilkan jika polling gagal.
                }
            };

            renderChart(initialData);
            setInterval(refreshDashboard, 15000);
        })();
    </script>
@endpush

@extends('layouts.app')

@push('styles')
    <style>
        .statistics-hero { background: linear-gradient(135deg, rgba(0,77,64,.08), rgba(38,166,154,.08)); border-radius: 1.25rem; }
        .statistics-card { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1.2rem rgba(16,24,40,.07); }
        .statistics-card.primary { background: linear-gradient(135deg, var(--sidkes-primary), #087f6b); color: #fff; }
        .statistics-card .stat-icon { font-size: 1.4rem; opacity: .82; }
        .chart-card { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1.2rem rgba(16,24,40,.07); }
        .chart-box { height: 285px; position: relative; }
        .chart-empty { align-items: center; color: #89939d; display: flex; flex-direction: column; height: 100%; justify-content: center; text-align: center; }
        .chart-empty i { font-size: 2.5rem; }
        .table-card { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1.2rem rgba(16,24,40,.07); }
        .live-status { align-items: center; display: inline-flex; gap: .45rem; }
        .live-status .dot { background: #16a34a; border-radius: 50%; box-shadow: 0 0 0 5px rgba(22,163,74,.12); height: 8px; width: 8px; }
        .live-status.loading .dot { animation: pulse 1s infinite; background: #f59e0b; }
        @keyframes pulse { 50% { opacity: .35; transform: scale(.75); } }
    </style>
@endpush

@section('content')
    @php
        $stats = $stats ?? [];
        $programStats = collect($programStats ?? []);
        $wilayahStats = collect($wilayahStats ?? []);
        $initialSnapshot = [
            'stats' => $stats,
            'programStats' => $programStats->values()->all(),
            'wilayahStats' => $wilayahStats->values()->all(),
            'chartData' => $chartData ?? [
                'program' => ['labels' => [], 'values' => []],
                'wilayah' => ['labels' => [], 'warga' => [], 'penerima' => []],
            ],
            'visitorStats' => $visitorStats ?? ['hariIni' => 0, 'total' => 0],
            'updatedAt' => $updatedAt ?? now()->toIso8601String(),
        ];
    @endphp

    <div id="statistics-config"
         data-data-url="{{ route('statistik.data') }}"
         data-initial-snapshot="{{ base64_encode(json_encode($initialSnapshot)) }}"
         hidden></div>

    <div class="container py-4 py-lg-5">
        <div class="statistics-hero d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 mb-4">
            <div>
                <div class="text-uppercase small fw-bold text-teal mb-2">Dashboard transparansi publik</div>
                <h1 class="h2 fw-bold text-teal mb-2">Statistik Kesejahteraan Sosial</h1>
                <p class="text-muted mb-0">Rekapitulasi data DTKS, program, dan penyaluran bantuan desa.</p>
            </div>
            <div class="text-end">
                <div id="statistics-status" class="live-status text-success small fw-semibold" aria-live="polite">
                    <span class="dot"></span> Terhubung ke data terbaru
                </div>
                <div id="statistics-updated" class="small text-muted mt-1">
                    Diperbarui {{ date('H:i:s', strtotime($updatedAt ?? 'now')) }} WIB
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="card statistics-card primary h-100 p-4">
                    <div class="d-flex justify-content-between"><span class="small opacity-75">Total warga terdata</span><i class="bi bi-people stat-icon"></i></div>
                    <div class="display-6 fw-bold mt-3" data-stat="totalWarga">{{ number_format($stats['totalWarga'] ?? 0, 0, ',', '.') }}</div>
                    <div class="small opacity-75">Data warga tervalidasi</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card statistics-card h-100 p-4">
                    <div class="d-flex justify-content-between"><span class="small text-muted">Penerima aktif</span><i class="bi bi-hand-thumbs-up text-success stat-icon"></i></div>
                    <div class="display-6 fw-bold text-success mt-3" data-stat="penerimaAktif">{{ number_format($stats['penerimaAktif'] ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">Penyaluran tercatat</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card statistics-card h-100 p-4">
                    <div class="d-flex justify-content-between"><span class="small text-muted">Usulan menunggu</span><i class="bi bi-hourglass-split text-warning stat-icon"></i></div>
                    <div class="display-6 fw-bold text-warning mt-3" data-stat="pendingUsulan">{{ number_format($stats['pendingUsulan'] ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">Perlu proses validasi</div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card statistics-card h-100 p-4">
                    <div class="d-flex justify-content-between"><span class="small text-muted">Program aktif</span><i class="bi bi-box-seam text-info stat-icon"></i></div>
                    <div class="display-6 fw-bold text-info mt-3" data-stat="programAktif">{{ number_format($stats['programAktif'] ?? 0, 0, ',', '.') }}</div>
                    <div class="small text-muted">Program bantuan berjalan</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card statistics-card h-100 p-4">
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Pengunjung hari ini</span>
                        <i class="bi bi-person-walking text-primary stat-icon"></i>
                    </div>
                    <div class="display-6 fw-bold text-primary mt-3" data-visitor-stat="hariIni">
                        {{ number_format($visitorStats['hariIni'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="small text-muted">Satu hitungan per sesi per hari</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card statistics-card h-100 p-4">
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Total pengunjung website</span>
                        <i class="bi bi-graph-up-arrow text-success stat-icon"></i>
                    </div>
                    <div class="display-6 fw-bold text-success mt-3" data-visitor-stat="total">
                        {{ number_format($visitorStats['total'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="small text-muted">Akumulasi sejak fitur diaktifkan</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="card chart-card h-100">
                    <div class="card-header bg-white border-0 p-4 pb-2">
                        <h2 class="h5 fw-bold mb-1"><i class="bi bi-pie-chart text-teal me-2"></i>Penyaluran per program</h2>
                        <p class="small text-muted mb-0">Angka mengikuti kolom terisi pada program bantuan.</p>
                    </div>
                    <div class="card-body px-4 pt-2">
                        <div class="chart-box">
                            <canvas id="programChart" aria-label="Grafik penyaluran berdasarkan program" role="img"></canvas>
                            <div id="programChartEmpty" class="chart-empty d-none"><i class="bi bi-pie-chart mb-2"></i>Belum ada program bantuan.</div>
                        </div>
                        <div class="table-responsive mt-2">
                            <table class="table table-sm align-middle mb-0">
                                <thead><tr><th>Program</th><th class="text-end">Terisi / Kuota</th></tr></thead>
                                <tbody id="programTableBody">
                                    @forelse($programStats as $program)
                                        <tr><td>{{ $program['label'] }}</td><td class="text-end">{{ number_format($program['value'], 0, ',', '.') }} / {{ number_format($program['quota'], 0, ',', '.') }}</td></tr>
                                    @empty
                                        <tr><td colspan="2" class="text-center text-muted">Belum ada data.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card chart-card h-100">
                    <div class="card-header bg-white border-0 p-4 pb-2">
                        <h2 class="h5 fw-bold mb-1"><i class="bi bi-bar-chart-line text-teal me-2"></i>Sebaran warga per wilayah</h2>
                        <p class="small text-muted mb-0">Perbandingan warga tervalidasi dan penerima bantuan aktif.</p>
                    </div>
                    <div class="card-body px-4 pt-2">
                        <div class="chart-box">
                            <canvas id="wilayahChart" aria-label="Grafik sebaran warga per wilayah" role="img"></canvas>
                            <div id="wilayahChartEmpty" class="chart-empty d-none"><i class="bi bi-bar-chart mb-2"></i>Belum ada data wilayah.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-header bg-white border-0 p-4 pb-2">
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-geo-alt text-teal me-2"></i>Rekapitulasi per wilayah RT/RW</h2>
                <p class="small text-muted mb-0">Ringkasan agregat tanpa menampilkan data pribadi warga.</p>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-4">Wilayah</th><th>Total terdata</th><th>Penerima bantuan</th><th class="pe-4 text-end">Persentase penerima</th></tr></thead>
                    <tbody id="wilayahTableBody">
                        @forelse($wilayahStats as $wilayah)
                            @php($percentage = $wilayah['warga'] > 0 ? round(($wilayah['penerima'] / $wilayah['warga']) * 100, 1) : 0)
                            <tr><td class="ps-4 fw-semibold">{{ $wilayah['label'] }}</td><td>{{ number_format($wilayah['warga'], 0, ',', '.') }}</td><td>{{ number_format($wilayah['penerima'], 0, ',', '.') }}</td><td class="pe-4 text-end">{{ $percentage }}%</td></tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data wilayah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            const statisticsConfig = document.getElementById('statistics-config');
            const dataUrl = statisticsConfig?.dataset.dataUrl || '';
            let initialSnapshot = {};

            try {
                initialSnapshot = JSON.parse(
                    atob(statisticsConfig?.dataset.initialSnapshot || 'e30=')
                );
            } catch (error) {
                initialSnapshot = {};
            }
            let programChart = null;
            let wilayahChart = null;

            const formatNumber = (value) => new Intl.NumberFormat('id-ID').format(Number(value || 0));

            const updateSummary = (stats = {}, visitorStats = {}) => {
                document.querySelectorAll('[data-stat]').forEach((element) => {
                    const key = element.dataset.stat;
                    element.textContent = formatNumber(stats[key]);
                });

                document.querySelectorAll('[data-visitor-stat]').forEach((element) => {
                    const key = element.dataset.visitorStat;
                    element.textContent = formatNumber(visitorStats[key]);
                });
            };

            const setChartState = (canvasId, emptyId, hasData) => {
                const canvas = document.getElementById(canvasId);
                const empty = document.getElementById(emptyId);
                canvas?.classList.toggle('d-none', !hasData);
                empty?.classList.toggle('d-none', hasData);
            };

            const renderProgramChart = (chartData = {}) => {
                const labels = chartData.labels || [];
                const values = chartData.values || [];
                const hasData = labels.length > 0 && values.some((value) => Number(value) > 0);
                const canRender = typeof window.Chart !== 'undefined';
                setChartState('programChart', 'programChartEmpty', hasData && canRender);

                if (!hasData || !canRender) {
                    programChart?.destroy();
                    programChart = null;
                    return;
                }

                if (!programChart) {
                    programChart = new Chart(document.getElementById('programChart'), {
                        type: 'doughnut',
                        data: { labels, datasets: [{ data: values, backgroundColor: ['#00695c', '#0d6efd', '#f59f00', '#dc3545', '#6f42c1', '#20c997'], borderWidth: 0 }] },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (context) => ' ' + context.label + ': ' + formatNumber(context.raw) } } } }
                    });
                } else {
                    programChart.data.labels = labels;
                    programChart.data.datasets[0].data = values;
                    programChart.update('none');
                }
            };

            const renderWilayahChart = (chartData = {}) => {
                const labels = chartData.labels || [];
                const warga = chartData.warga || [];
                const penerima = chartData.penerima || [];
                const hasData = labels.length > 0;
                const canRender = typeof window.Chart !== 'undefined';
                setChartState('wilayahChart', 'wilayahChartEmpty', hasData && canRender);

                if (!hasData || !canRender) {
                    wilayahChart?.destroy();
                    wilayahChart = null;
                    return;
                }

                const datasets = [
                    { label: 'Warga tervalidasi', data: warga, backgroundColor: 'rgba(13, 110, 253, .72)', borderRadius: 7 },
                    { label: 'Penerima bantuan', data: penerima, backgroundColor: 'rgba(25, 135, 84, .78)', borderRadius: 7 }
                ];

                if (!wilayahChart) {
                    wilayahChart = new Chart(document.getElementById('wilayahChart'), {
                        type: 'bar', data: { labels, datasets },
                        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (context) => ' ' + context.dataset.label + ': ' + formatNumber(context.raw) } } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                    });
                } else {
                    wilayahChart.data.labels = labels;
                    wilayahChart.data.datasets = datasets;
                    wilayahChart.update('none');
                }
            };

            const renderProgramTable = (programs = []) => {
                const body = document.getElementById('programTableBody');
                if (!body) return;
                body.replaceChildren();
                if (!programs.length) {
                    const row = body.insertRow();
                    const cell = row.insertCell();
                    cell.colSpan = 2;
                    cell.className = 'text-center text-muted';
                    cell.textContent = 'Belum ada data.';
                    return;
                }
                programs.forEach((program) => {
                    const row = body.insertRow();
                    row.insertCell().textContent = program.label || 'Program bantuan';
                    const value = row.insertCell();
                    value.className = 'text-end';
                    value.textContent = formatNumber(program.value) + ' / ' + formatNumber(program.quota);
                });
            };

            const renderWilayahTable = (wilayah = []) => {
                const body = document.getElementById('wilayahTableBody');
                if (!body) return;
                body.replaceChildren();
                if (!wilayah.length) {
                    const row = body.insertRow();
                    const cell = row.insertCell();
                    cell.colSpan = 4;
                    cell.className = 'text-center text-muted py-4';
                    cell.textContent = 'Belum ada data wilayah.';
                    return;
                }
                wilayah.forEach((item) => {
                    const warga = Number(item.warga || 0);
                    const penerima = Number(item.penerima || 0);
                    const row = body.insertRow();
                    row.insertCell().textContent = item.label || '-';
                    row.insertCell().textContent = formatNumber(warga);
                    row.insertCell().textContent = formatNumber(penerima);
                    const percentage = row.insertCell();
                    percentage.className = 'text-end pe-4';
                    percentage.textContent = (warga > 0 ? ((penerima / warga) * 100).toFixed(1) : '0') + '%';
                });
            };

            const renderSnapshot = (snapshot) => {
                updateSummary(snapshot.stats || {}, snapshot.visitorStats || {});
                renderProgramChart(snapshot.chartData?.program || {});
                renderWilayahChart(snapshot.chartData?.wilayah || {});
                renderProgramTable(snapshot.programStats || []);
                renderWilayahTable(snapshot.wilayahStats || []);
                if (snapshot.updatedAt) {
                    document.getElementById('statistics-updated').textContent = 'Diperbarui ' + new Date(snapshot.updatedAt).toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta' }) + ' WIB';
                }
            };

            const refresh = async () => {
                const status = document.getElementById('statistics-status');
                status?.classList.add('loading');
                try {
                    const response = await fetch(dataUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store' });
                    if (!response.ok) throw new Error('Gagal mengambil statistik');
                    renderSnapshot(await response.json());
                    if (status) status.innerHTML = '<span class="dot"></span> Terhubung ke data terbaru';
                } catch (error) {
                    if (status) status.innerHTML = '<span class="dot" style="background:#dc3545"></span> Menampilkan data terakhir';
                } finally {
                    status?.classList.remove('loading');
                }
            };

            renderSnapshot(initialSnapshot);
            setInterval(refresh, 15000);
        })();
    </script>
@endpush

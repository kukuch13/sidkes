<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Panel Warga | SIDKES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>.bg-teal { background-color: #004D40; }</style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-teal shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">SIDKES - Portal Warga</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </nav>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="alert alert-success border-0 shadow-sm mb-4">
                    <h5 class="alert-heading"><i class="bi bi-person-check-fill me-2"></i> Selamat Datang!</h5>
                    <p class="mb-0">Berikut adalah status kepesertaan kesejahteraan sosial Anda berdasarkan NIK <strong>{{ Auth::user()->username }}</strong>.</p>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold py-3">Status Penerimaan Bantuan</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div><strong>Bantuan Langsung Tunai (BLT) Dana Desa</strong><br><small class="text-muted">Periode Aktif: 2026</small></div>
                                <span class="badge bg-success rounded-pill px-3 py-2">Aktif / Terdaftar</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div><strong>Program Keluarga Harapan (PKH)</strong><br><small class="text-muted">Syarat: Memiliki komponen kesehatan/pendidikan</small></div>
                                <span class="badge bg-secondary rounded-pill px-3 py-2">Tidak Terdaftar</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card shadow-sm border-0 bg-white">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-info-circle fs-2 text-warning mb-2"></i>
                        <h5>Terdapat Ketidaksesuaian Data?</h5>
                        <p class="text-muted mb-0">Jika status ekonomi Anda berubah atau terdapat data yang salah, silakan hubungi Ketua RT setempat untuk dilakukan proses pemutakhiran data (Update DTKS).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>

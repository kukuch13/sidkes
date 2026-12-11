@extends('layouts.dashboard')
@section('role_name', 'Administrator Desa')
@section('page_title', 'Dashboard Utama')
@section('sidebar_menu')
    <a href="#" class="active mb-2"><i class="bi bi-speedometer2 me-3"></i> Dashboard</a>
    <a href="#" class="mb-2"><i class="bi bi-people me-3"></i> Data Warga (DTKS)</a>
    <a href="#" class="mb-2"><i class="bi bi-box-seam me-3"></i> Program Bantuan</a>
    <a href="#" class="mb-2"><i class="bi bi-check2-square me-3"></i> Validasi Usulan <span class="badge bg-danger float-end rounded-pill">5</span></a>
    <a href="#" class="mb-2"><i class="bi bi-printer me-3"></i> Cetak Laporan</a>
    <a href="#" class="mb-2"><i class="bi bi-gear me-3"></i> Pengaturan</a>
@endsection
@section('content')
    <!-- Baris Kartu Indikator -->
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100" style="background-color: #0d47a1;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">Total Warga DTKS</h6>
                    <h2 class="mb-0 fw-bold">1,250</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100" style="background-color: #2e7d32;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">Penerima Aktif</h6>
                    <h2 class="mb-0 fw-bold">850</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-dark shadow-sm border-0 h-100" style="background-color: #ffb300;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">Menunggu Validasi</h6>
                    <h2 class="mb-0 fw-bold">15 Usulan</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white shadow-sm border-0 h-100" style="background-color: #00acc1;">
                <div class="card-body py-4">
                    <h6 class="card-title fw-semibold opacity-75">Program Aktif</h6>
                    <h2 class="mb-0 fw-bold">3 Program</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Usulan -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3 border-bottom">Usulan Terbaru dari RT/RW</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Nama Warga</th>
                            <th class="py-3">Pengusul</th>
                            <th class="py-3">Jenis Bantuan</th>
                            <th class="py-3">Status</th>
                            <th class="pe-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 py-3">Budi Santoso</td>
                            <td class="py-3">RT 01 / RW 01</td>
                            <td class="py-3">BLT Dana Desa</td>
                            <td class="py-3"><span class="badge text-dark rounded-1" style="background-color: #ffca28;">Menunggu</span></td>
                            <td class="pe-4 py-3"><button class="btn btn-sm btn-primary px-3 rounded-1">Validasi</button></td>
                        </tr>
                        <tr>
                            <td class="ps-4 py-3">Siti Aminah</td>
                            <td class="py-3">RT 03 / RW 01</td>
                            <td class="py-3">PKH</td>
                            <td class="py-3"><span class="badge text-dark rounded-1" style="background-color: #ffca28;">Menunggu</span></td>
                            <td class="pe-4 py-3"><button class="btn btn-sm btn-primary px-3 rounded-1">Validasi</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

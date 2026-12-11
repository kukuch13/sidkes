@extends('layouts.dashboard')

@section('role_name', 'Ketua RT')
@section('page_title', 'Dashboard Ketua RT')

@section('sidebar_menu')
    <a href="{{ route('dashboard.rt') }}" class="{{ request()->routeIs('dashboard.rt') ? 'active' : '' }} mb-2"><i class="bi bi-speedometer2 me-2"></i> Beranda RT</a>
    <a href="{{ route('dashboard.warga') }}" class="{{ request()->routeIs('dashboard.warga*') ? 'active' : '' }} mb-2"><i class="bi bi-people me-2"></i> Input Warga DTKS</a>
@endsection

@section('content')
    @if(! $wilayah)
        <div class="alert alert-warning border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Akun ini belum terhubung dengan master wilayah Ketua RT. Hubungi admin desa.
        </div>
    @else
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <strong>{{ $wilayah->kode_wilayah }} — {{ $wilayah->nama_ketua }}</strong>
                <div class="small">Data dashboard dibatasi untuk wilayah RT Anda.</div>
            </div>
            <i class="bi bi-person-badge fs-2"></i>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 border-start border-4 border-primary shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Warga di Wilayah Saya</small>
                    <h2 class="mb-0 text-primary">{{ number_format($stats['totalWarga']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 border-start border-4 border-warning shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Usulan Pending</small>
                    <h2 class="mb-0 text-warning">{{ number_format($stats['pending']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 border-start border-4 border-success shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Usulan Disetujui</small>
                    <h2 class="mb-0 text-success">{{ number_format($stats['disetujui']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 border-start border-4 border-danger shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Usulan Ditolak</small>
                    <h2 class="mb-0 text-danger">{{ number_format($stats['ditolak']) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold py-3">
            <i class="bi bi-list-check me-2 text-teal"></i>
            Riwayat Usulan Wilayah Saya
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Tanggal &amp; Waktu Usulan</th>
                        <th>Nama Warga</th>
                        <th>Program</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsulan as $usulan)
                        <tr>
                            <td class="ps-3 text-nowrap small">
                                <div>{{ $usulan->tanggal_usulan?->format('d-m-Y') ?? '-' }}</div>
                                <div class="text-muted">
                                    Dikirim {{ $usulan->created_at?->format('d-m-Y H:i') ?? '-' }} WIB
                                </div>
                            </td>
                            <td>{{ $usulan->warga?->nama_lengkap ?? '-' }}</td>
                            <td>{{ $usulan->bantuan?->nama_program ?? '-' }}</td>
                            <td>{{ $usulan->keterangan ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $usulan->status === 'Disetujui' ? 'bg-success' : ($usulan->status === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $usulan->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                Belum ada usulan pada wilayah ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

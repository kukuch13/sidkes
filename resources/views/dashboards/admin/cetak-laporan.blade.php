@extends('layouts.admin')

@section('page_title', 'Cetak Laporan / Rekapitulasi Bantuan')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>
        Generator Laporan Bantuan Tersalurkan
    </div>

    <div class="card-body p-4">
        <form method="GET"
              action="{{ route('admin.laporan') }}">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Jenis Laporan
                    </label>

                    <select name="jenis"
                            class="form-select">

                        <option value="nominatif"
                            {{ $filters['jenis'] === 'nominatif'
                                ? 'selected'
                                : '' }}>
                            Daftar Nominatif Bantuan Tersalurkan
                        </option>

                        <option value="rekap"
                            {{ $filters['jenis'] === 'rekap'
                                ? 'selected'
                                : '' }}>
                            Rekapitulasi per Program Bantuan
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Program Bantuan
                    </label>

                    <select name="id_bantuan"
                            class="form-select">

                        <option value="">
                            Semua Program Bantuan
                        </option>

                        @foreach($programs as $program)
                            <option
                                value="{{ $program->id_bantuan }}"
                                {{ (string) $filters['id_bantuan']
                                    === (string) $program->id_bantuan
                                    ? 'selected'
                                    : '' }}>
                                {{ $program->nama_program }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Bulan / Tahun
                    </label>

                    <input type="month"
                           name="periode"
                           class="form-control"
                           value="{{ $filters['periode'] }}">

                    <small class="text-muted">
                        Kosongkan untuk semua periode.
                    </small>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Filter Wilayah
                    </label>

                    <select name="pengusul_rt"
                            class="form-select">

                        <option value="">
                            Semua Wilayah Desa
                        </option>

                        @foreach($rtOptions as $rt)
                            <option value="{{ $rt }}"
                                {{ $filters['pengusul_rt'] === $rt
                                    ? 'selected'
                                    : '' }}>
                                {{ $rt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Tanda Tangan Pengesahan
                    </label>

                    <select name="penandatangan"
                            class="form-select">
                        <option>
                            Kepala Desa Kemurang Wetan
                        </option>
                        <option>
                            Sekretaris Desa
                        </option>
                    </select>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2
                        border-top pt-4 mt-4">

                <button type="submit"
                        class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>
                    Tampilkan Rekap
                </button>

                <button type="submit"
                        class="btn btn-danger"
                        formaction="{{ route(
                            'admin.laporan.print'
                        ) }}"
                        formtarget="_blank">
                    <i class="bi bi-printer me-2"></i>
                    Cetak / Simpan PDF
                </button>

                <button type="submit"
                        class="btn btn-success"
                        formaction="{{ route(
                            'admin.laporan.export'
                        ) }}">
                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Export Excel
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">
                    Total Bantuan Tersalurkan
                </small>

                <h3 class="mb-0 text-success">
                    {{ number_format($rows->count()) }}
                    <small class="fs-6">KPM</small>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">
                    Program Tersalurkan
                </small>

                <h3 class="mb-0 text-primary">
                    {{ number_format($summary->count()) }}
                    <small class="fs-6">Program</small>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">
                    Periode Laporan
                </small>

                <h5 class="mb-0">
                    {{ $filters['periode'] ?: 'Semua Periode' }}
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white fw-bold py-3">
        Rekapitulasi per Program Bantuan
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" width="70">No</th>
                    <th>Program Bantuan</th>
                    <th>Sumber Dana</th>
                    <th>Periode</th>
                    <th class="text-end pe-4">
                        Jumlah Tersalurkan
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse($summary as $item)
                    <tr>
                        <td class="ps-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item['program'] }}
                        </td>

                        <td>
                            {{ $item['sumber_dana'] }}
                        </td>

                        <td>
                            {{ $item['periode_tahun'] }}
                        </td>

                        <td class="text-end pe-4">
                            <span class="badge bg-success">
                                {{ number_format($item['jumlah']) }}
                                KPM
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"
                            class="text-center py-4 text-muted">
                            Belum ada bantuan yang tersalurkan
                            sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold py-3">
        Daftar Nominatif Penerima
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" width="70">No</th>
                    <th>Tanggal &amp; Waktu Penyaluran (WIB)</th>
                    <th>NIK</th>
                    <th>Nama Warga</th>
                    <th>Program Bantuan</th>
                    <th>Wilayah</th>
                    <th class="pe-4">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td class="ps-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="text-nowrap">
                            {{ $row->tanggal_penyaluran?->format(
                                'd-m-Y H:i'
                            ) ?? '-' }}@if($row->tanggal_penyaluran) WIB @endif
                        </td>

                        <td>
                            {{ $row->warga?->nik ?? '-' }}
                        </td>

                        <td class="fw-semibold">
                            {{ $row->warga?->nama_lengkap ?? '-' }}
                        </td>

                        <td>
                            {{ $row->bantuan?->nama_program ?? '-' }}
                        </td>

                        <td>
                            {{ $row->pengusul_rt }}
                        </td>

                        <td class="pe-4">
                            {{ $row->keterangan ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"
                            class="text-center py-4 text-muted">
                            Belum ada data penerima.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

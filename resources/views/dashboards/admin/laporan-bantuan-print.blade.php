<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bantuan Tersalurkan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            margin: 0;
        }

        .toolbar {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
        }

        .toolbar button,
        .toolbar a {
            background: #0d6efd;
            border: 0;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            padding: 8px 12px;
            text-decoration: none;
        }

        .toolbar a {
            background: #6c757d;
        }

        .kop {
            border-bottom: 3px double #111;
            margin-bottom: 14px;
            min-height: 92px;
            padding: 4px 96px 10px;
            position: relative;
            text-align: center;
        }

        .kop-logo {
            height: 78px;
            object-fit: contain;
            position: absolute;
            left: 0;
            top: 0;
            width: 78px;
        }

        .kop-content {
            font-family: "Times New Roman", Times, serif;
            line-height: 1.15;
        }

        .kop-agency {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.08em;
            margin: 0;
            text-transform: uppercase;
        }

        .kop h1 {
            font-size: 22px;
            letter-spacing: 0.08em;
            margin: 1px 0 5px;
            text-transform: uppercase;
        }

        .kop h2 {
            font-size: 14px;
            letter-spacing: 0.04em;
            margin: 0;
            text-transform: uppercase;
        }

        .kop p {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            margin: 5px 0 0;
        }

        .meta {
            display: grid;
            grid-template-columns: 160px 1fr 160px 1fr;
            margin-bottom: 14px;
        }

        .meta div {
            border: 1px solid #bbb;
            min-height: 24px;
            padding: 5px 7px;
        }

        .meta .label {
            background: #f2f2f2;
            font-weight: bold;
        }

        table {
            border-collapse: collapse;
            margin-bottom: 18px;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #e9ecef;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin: 12px 0 6px;
        }

        .signature {
            float: right;
            margin-top: 12px;
            text-align: center;
            width: 250px;
        }

        .signature .space {
            height: 65px;
        }

        @media print {
            .toolbar {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    @php($reportSettings = $siteSettings ?? null)

    <div class="toolbar">
        <button type="button"
                onclick="window.print()">
            Cetak
        </button>

        <a href="{{ route('admin.laporan') }}">
            Kembali
        </a>
    </div>

    <div class="kop">
        <img
            class="kop-logo"
            src="{{ asset(
                $reportSettings?->logo_path
                    ?? 'img/logo-desa-kemurang-wetan.png'
            ) }}"
            alt="Logo Desa {{ $reportSettings->nama_desa ?? 'Kemurang Wetan' }}"
        >

        <div class="kop-content">
            <div class="kop-agency">Pemerintah Desa</div>
            <h1>{{ $reportSettings->nama_desa ?? 'Kemurang Wetan' }}</h1>
            <h2>Laporan Bantuan Tersalurkan</h2>
            <p>
                Rekapitulasi penerima bantuan berdasarkan data
                {{ $reportSettings->nama_aplikasi ?? 'SIDKES' }}
            </p>
        </div>
    </div>

    <div class="meta">
        <div class="label">Jenis Laporan</div>
        <div>
            {{ $filters['jenis'] === 'rekap'
                ? 'Rekapitulasi per Program'
                : 'Daftar Nominatif Penerima' }}
        </div>

        <div class="label">Periode</div>
        <div>
            {{ $filters['periode'] ?: 'Semua Periode' }}
        </div>

        <div class="label">Wilayah</div>
        <div>
            {{ $filters['pengusul_rt'] ?: 'Semua Wilayah' }}
        </div>

        <div class="label">Dicetak</div>
        <div>
            {{ $printedAt->format('d-m-Y H:i') }} WIB
        </div>
    </div>

    @if($filters['jenis'] === 'rekap')
        <div class="section-title">
            Rekapitulasi per Program Bantuan
        </div>

        <table>
            <thead>
                <tr>
                    <th width="45">No</th>
                    <th>Program Bantuan</th>
                    <th>Sumber Dana</th>
                    <th>Periode</th>
                    <th>Jumlah Tersalurkan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($summary as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item['program'] }}</td>
                        <td>{{ $item['sumber_dana'] }}</td>
                        <td class="text-center">
                            {{ $item['periode_tahun'] }}
                        </td>
                        <td class="text-right">
                            {{ number_format($item['jumlah']) }}
                            KPM
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"
                            class="text-center">
                            Tidak ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="section-title">
        Daftar Nominatif Penerima Bantuan
    </div>

    <table>
        <thead>
            <tr>
                <th width="35">No</th>
                <th>Tanggal &amp; Waktu Penyaluran (WIB)</th>
                <th>NIK</th>
                <th>Nama Warga</th>
                <th>Program Bantuan</th>
                <th>Wilayah</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>
                    <td>
                        {{ $row->tanggal_penyaluran?->format(
                            'd-m-Y H:i'
                        ) ?? '-' }}@if($row->tanggal_penyaluran) WIB @endif
                    </td>
                    <td>{{ $row->warga?->nik ?? '-' }}</td>
                    <td>
                        {{ $row->warga?->nama_lengkap ?? '-' }}
                    </td>
                    <td>
                        {{ $row->bantuan?->nama_program ?? '-' }}
                    </td>
                    <td>{{ $row->pengusul_rt }}</td>
                    <td>{{ $row->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"
                        class="text-center">
                        Tidak ada data penerima.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>
            {{ $reportSettings->nama_desa ?? 'Kemurang Wetan' }},
            {{ $printedAt->format('d-m-Y') }}
        </div>
        <div>
            {{ $filters['penandatangan']
                ?? 'Kepala Desa ' . (
                    $reportSettings->nama_desa
                    ?? 'Kemurang Wetan'
                ) }}
        </div>
        <div class="space"></div>
        <strong>
            (........................................)
        </strong>
    </div>
</body>
</html>

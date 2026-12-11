@extends('layouts.admin')

@section('page_title', 'Validasi Usulan RT/RW')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"
         role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">
        <strong>Validasi gagal:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="alert alert-warning border-0 shadow-sm
            d-flex align-items-center"
     role="alert">

    <i class="bi bi-info-circle-fill fs-4 me-3"></i>

    <div>
        Terdapat
        <strong>
            <span data-pending-count>{{ $pendingCount ?? 0 }}</span>
            usulan pending
        </strong>
        yang memerlukan verifikasi administrasi desa.
    </div>
</div>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white fw-bold py-3
                d-flex justify-content-between
                align-items-center">

        <span>
            Antrean Validasi (Pending)
        </span>

        <button class="btn btn-sm btn-primary bg-teal border-0"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahUsulan">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Usulan
        </button>
    </div>

    <div class="card-body border-bottom">
        <form method="GET"
              action="{{ route('admin.validasi') }}">

            <div class="row g-2">
                <div class="col-md-9">
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Cari nama, NIK, RT, atau keterangan...">
                </div>

                <div class="col-md-3">
                    <button type="submit"
                            class="btn btn-success">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.validasi') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4 text-center"
                            width="60">
                            No
                        </th>

                        <th>
                            Tanggal &amp; Waktu Usulan
                        </th>

                        <th>
                            Nama Warga (NIK)
                        </th>

                        <th>
                            Program Bantuan
                        </th>

                        <th>
                            Pengusul (RT/RW)
                        </th>

                        <th>
                            Keterangan / Kondisi
                        </th>

                        <th class="pe-4 text-center">
                            Tindakan Validasi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usulans as $usulan)
                        <tr>
                            <td class="ps-4 text-center fw-bold">
                                {{ $usulans->firstItem() + $loop->index }}
                            </td>

                            <td class="text-muted small text-nowrap">
                                <div>
                                    {{ $usulan->tanggal_usulan?->format(
                                        'd-m-Y'
                                    ) ?? '-' }}
                                </div>
                                <div class="small text-muted">
                                    Diajukan:
                                    {{ $usulan->created_at?->format(
                                        'd-m-Y H:i'
                                    ) ?? '-' }} WIB
                                </div>
                            </td>

                            <td>
                                <strong>
                                    {{ $usulan->warga?->nama_lengkap
                                        ?? 'Warga tidak ditemukan' }}
                                </strong>
                                <br>
                                <span class="text-muted small">
                                    {{ $usulan->warga?->nik ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if($usulan->bantuan)
                                    <span class="fw-semibold">
                                        {{ $usulan->bantuan->nama_program }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        Kuota:
                                        {{ $usulan->bantuan->terisi }}
                                        /
                                        {{ $usulan->bantuan->kuota }}
                                    </small>
                                @else
                                    <span class="text-danger small">
                                        Belum dipilih
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $usulan->pengusul_rt }}
                            </td>

                            <td>
                                {{ $usulan->keterangan ?? '-' }}
                            </td>

                            <td class="pe-4 text-center">
                                <div class="d-flex flex-column gap-2">

                                    <form
                                        action="{{ route(
                                            'admin.validasi.approve',
                                            $usulan->id_usulan
                                        ) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        @if(! $usulan->id_bantuan)
                                            <select
                                                name="id_bantuan"
                                                class="form-select form-select-sm mb-2"
                                                required>

                                                <option value="">
                                                    Pilih program
                                                </option>

                                                @foreach($programs as $program)
                                                    <option
                                                        value="{{ $program->id_bantuan }}">
                                                        {{ $program->nama_program }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <button type="submit"
                                                class="btn btn-sm btn-success"
                                                @disabled(
                                                    ! $usulan->id_bantuan
                                                    && $programs->isEmpty()
                                                )>
                                            <i class="bi bi-check-lg"></i>
                                            Setuju
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route(
                                            'admin.validasi.reject',
                                            $usulan->id_usulan
                                        ) }}"
                                        method="POST"
                                        onsubmit="return isiAlasanTolak(this)">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="alasan_penolakan"
                                               value="">

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-x-lg"></i>
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada usulan pending.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($usulans->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $usulans->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Usulan -->
<div class="modal fade"
     id="modalTambahUsulan"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <form action="{{ route('admin.validasi.store') }}"
              method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Tambah Usulan Bantuan
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nama Warga
                            </label>

                            <select name="id_warga"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Warga --
                                </option>

                                @foreach($wargaList as $warga)
                                    <option
                                        value="{{ $warga->id_warga }}"
                                        {{ old('id_warga') == $warga->id_warga
                                            ? 'selected'
                                            : '' }}>
                                        {{ $warga->nama_lengkap }}
                                        - {{ $warga->nik }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Program Bantuan
                            </label>

                            <select name="id_bantuan"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Program --
                                </option>

                                @foreach($programs as $program)
                                    <option
                                        value="{{ $program->id_bantuan }}"
                                        {{ old('id_bantuan') == $program->id_bantuan
                                            ? 'selected'
                                            : '' }}>
                                        {{ $program->nama_program }}
                                        ({{ $program->terisi }}/{{ $program->kuota }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Tanggal Usulan
                            </label>

                            <input type="date"
                                   name="tanggal_usulan"
                                   class="form-control"
                                   value="{{ old(
                                       'tanggal_usulan',
                                       now()->format('Y-m-d')
                                   ) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>
                            <div class="form-text">
                                Waktu pengajuan dicatat otomatis saat disimpan (WIB/GMT+7).
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">
                                Pengusul RT/RW
                            </label>

                            <select name="pengusul_rt"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih wilayah pengusul --</option>
                                @foreach($wilayah as $item)
                                    <option value="{{ $item->kode_wilayah }}"
                                        @selected(old('pengusul_rt') === $item->kode_wilayah)>
                                        {{ $item->kode_wilayah }} — {{ $item->nama_ketua }}
                                    </option>
                                @endforeach
                            </select>
                            @if($wilayah->isEmpty())
                                <small class="text-danger d-block mt-1">
                                    Belum ada Ketua RT/RW aktif. Tambahkan melalui menu Master Ketua RT / RW.
                                </small>
                            @else
                                <small class="text-muted d-block mt-1">
                                    Daftar ini berasal dari master Ketua RT/RW yang berstatus aktif.
                                </small>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Keterangan / Kondisi
                            </label>

                            <textarea name="keterangan"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tuliskan alasan atau kondisi warga..."
                                      required>{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary bg-teal border-0">
                        Simpan Usulan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function isiAlasanTolak(form) {
        const alasan = window.prompt(
            'Tuliskan alasan penolakan usulan:'
        );

        if (alasan === null) {
            return false;
        }

        form.querySelector(
            '[name="alasan_penolakan"]'
        ).value = alasan.trim();

        return true;
    }
</script>

@endsection

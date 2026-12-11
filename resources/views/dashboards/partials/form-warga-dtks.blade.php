@php
    $isEdit = $warga !== null;
    $formMethod = $formMethod ?? 'POST';
    $formId = $formId ?? 'modalWarga';
    $formAction = $formAction ?? route('dashboard.warga.store');
    $wilayah = $wilayah ?? null;
    $rtOptions = $rtOptions ?? collect();
    $selectedJenisKelamin = old('jenis_kelamin', $warga?->jenis_kelamin);
    $selectedStatusPerkawinan = old('status_perkawinan', $warga?->status_perkawinan);
    $selectedStatusEkonomi = old('status_ekonomi', $warga?->status_ekonomi);
    $selectedKepemilikan = old('kepemilikan_rumah', $warga?->kepemilikan_rumah);
    $selectedKondisi = old('kondisi_rumah', $warga?->kondisi_rumah);
@endphp

<div class="modal fade" id="{{ $formId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form action="{{ $formAction }}" method="POST">
            @csrf
            @if($formMethod !== 'POST')
                @method($formMethod)
            @endif
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">{{ $isEdit ? 'Edit Pengajuan Warga DTKS' : 'Input Warga DTKS' }}</h5>
                        <small class="text-muted">Semua tanda <span class="text-danger">*</span> wajib diisi untuk pemeriksaan admin desa.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Data akan berstatus <strong>Menunggu Validasi</strong>. Pastikan NIK, KK, kondisi ekonomi, dan kondisi rumah sesuai hasil pendataan lapangan.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor KK <span class="text-danger">*</span></label>
                            <input type="text" name="no_kk" class="form-control" maxlength="16" minlength="16" inputmode="numeric" required value="{{ old('no_kk', $warga?->no_kk) }}" placeholder="16 digit Nomor KK">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="nik" class="form-control" maxlength="16" minlength="16" inputmode="numeric" required value="{{ old('nik', $warga?->nik) }}" placeholder="16 digit NIK">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Lengkap sesuai KTP <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap', $warga?->nama_lengkap) }}" placeholder="Nama lengkap warga">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ $selectedJenisKelamin === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $selectedJenisKelamin === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" class="form-control" required max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_lahir', $warga?->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Alamat Lengkap + RT/RW <span class="text-danger">*</span></label>
                            <input type="text" name="alamat_rt" class="form-control" maxlength="255" required list="rt-options-{{ $formId }}" value="{{ old('alamat_rt', $warga?->alamat_rt ?? '') }}" placeholder="Contoh: RT 05 / RW 01, Jalan ...">
                            @if($wilayah)
                                <small class="text-muted">Wajib memuat kode wilayah Anda: <strong>{{ $wilayah->kode_wilayah }}</strong>.</small>
                            @endif
                            @if($wilayah?->jenis === 'RW' && $rtOptions->isNotEmpty())
                                <datalist id="rt-options-{{ $formId }}">
                                    @foreach($rtOptions as $rtOption)
                                        <option value="{{ $rtOption->kode_wilayah }} / {{ $wilayah->kode_wilayah }}"></option>
                                    @endforeach
                                </datalist>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                            <select name="status_perkawinan" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $option)
                                    <option value="{{ $option }}" {{ $selectedStatusPerkawinan === $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Tanggungan <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_tanggungan" class="form-control" min="0" max="30" required value="{{ old('jumlah_tanggungan', $warga?->jumlah_tanggungan ?? 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" class="form-control" maxlength="20" value="{{ old('nomor_telepon', $warga?->nomor_telepon) }}" placeholder="Opsional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan Utama <span class="text-danger">*</span></label>
                            <input type="text" name="pekerjaan" class="form-control" maxlength="100" required value="{{ old('pekerjaan', $warga?->pekerjaan) }}" placeholder="Contoh: Buruh harian lepas">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penghasilan per Bulan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="penghasilan_bulanan" class="form-control" min="0" required value="{{ old('penghasilan_bulanan', $warga?->penghasilan_bulanan) }}" placeholder="Contoh: 1500000">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Ekonomi <span class="text-danger">*</span></label>
                            <select name="status_ekonomi" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Sangat Miskin', 'Miskin', 'Rentan Miskin'] as $option)
                                    <option value="{{ $option }}" {{ $selectedStatusEkonomi === $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kepemilikan Rumah <span class="text-danger">*</span></label>
                            <select name="kepemilikan_rumah" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Milik Sendiri', 'Kontrak / Sewa', 'Menumpang', 'Lainnya'] as $option)
                                    <option value="{{ $option }}" {{ $selectedKepemilikan === $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kondisi Rumah <span class="text-danger">*</span></label>
                            <select name="kondisi_rumah" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Layak', 'Tidak Layak', 'Rusak Ringan', 'Rusak Berat'] as $option)
                                    <option value="{{ $option }}" {{ $selectedKondisi === $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan Kondisi / Alasan Pengajuan</label>
                            <textarea name="catatan_dtks" class="form-control" rows="3" maxlength="2000" placeholder="Jelaskan kondisi warga, sumber penghasilan, atau hasil verifikasi lapangan.">{{ old('catatan_dtks', $warga?->catatan_dtks) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success bg-teal border-0"><i class="bi bi-send me-1"></i>{{ $isEdit ? 'Kirim Ulang untuk Validasi' : 'Kirim Data Warga' }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
